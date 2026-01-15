<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Featured portfolio for the grid
        $featuredPortfolio = \App\Models\PortfolioItem::latest()->take(8)->get();

        // Slider items: Randomized mix for variety (Limit 8)
        $sliderItems = \App\Models\PortfolioItem::whereHas('service')
                        ->where('is_featured', true)
                        ->inRandomOrder()
                        ->take(8)
                        ->get();

        // Fallback: If no featured items or less than 8, fill with random high-quality items
        if ($sliderItems->count() < 8) {
            $moreItems = \App\Models\PortfolioItem::whereHas('service')
                        ->where('is_featured', false)
                        ->inRandomOrder()
                        ->take(8 - $sliderItems->count())
                        ->get();
            $sliderItems = $sliderItems->merge($moreItems);
        }

        $sliderItems = $sliderItems->map(function($item) {
                            // Map simple category slug for the link
                            $cat = $item->service->category;
                            $slug = 'wedding'; // default
                            if ($cat === 'Reguler Event/Party' || $cat === 'Reguler') $slug = 'reguler-event';
                            if ($cat === 'Prewedding & Maternity' || $cat === 'Prewedding') $slug = 'prewedding-maternity';
                            if ($cat === 'Engagement & Siraman') $slug = 'engagement-siraman';
                            
                            $item->category_slug = $slug;
                            return $item;
                        });

        // Min prices for the "Services" grid
        $minPrices = [
            'reguler-event' => \App\Models\Service::where('category', 'Reguler Event/Party')
                                ->where(function($q) {
                                    $q->where('name', 'LIKE', '%Graduation%')
                                      ->orWhere('name', 'LIKE', '%Bridesmaid%')
                                      ->orWhere('name', 'LIKE', '%Party%');
                                })->min('price') ?? 0,
            'engagement-siraman' => \App\Models\Service::where('category', 'Engagement & Siraman')
                                ->where(function($q) {
                                     $q->where('name', 'LIKE', '%Engagement%')
                                       ->orWhere('name', 'LIKE', '%Siraman%')
                                       ->orWhere('name', 'LIKE', '%Birthday%');
                                })->min('price') ?? 0,
            'prewedding-maternity' => \App\Models\Service::where('category', 'Prewedding & Maternity')
                                ->orWhere('name', 'LIKE', '%Maternity%')->min('price') ?? 0,
            'wedding' => \App\Models\Service::where('category', 'Wedding')->min('price') ?? 0,
        ];



        // Define the 4 Main Categories to display
        // Define the 6 Main Categories to display (Expanded)
        $categoryConfig = [
            'wedding' => [
                'name' => 'Wedding',
                'description' => 'Ceremony & Reception',
                'db_category' => 'Wedding',
                'search_keywords' => ['Wedding']
            ],
            'prewedding-maternity' => [
                'name' => 'Prewedding & Maternity',
                'description' => 'Outdoor & Studio Session',
                'db_category' => 'Prewedding & Maternity',
                'search_keywords' => ['Prewedding', 'Maternity']
            ],
            'engagement-siraman' => [
                'name' => 'Engagement & Siraman',
                'description' => 'Engagement, Siraman, Recitation',
                'db_category' => 'Engagement & Siraman',
                'search_keywords' => ['Engagement', 'Siraman', 'Lamaran']
            ],
            'graduation' => [
                'name' => 'Graduation',
                'description' => 'Graduation & University Events',
                'db_category' => 'Reguler Event/Party',
                'search_keywords' => ['Graduation', 'Wisuda']
            ],
            'bridesmaid' => [
                'name' => 'Bridesmaid',
                'description' => 'Sister of the Bride/Groom',
                'db_category' => 'Reguler Event/Party',
                'search_keywords' => ['Bridesmaid', 'Family']
            ],
            'party' => [
                'name' => 'Party & Event',
                'description' => 'Birthday, Prom, Photoshoot',
                'db_category' => 'Reguler Event/Party',
                'search_keywords' => ['Party', 'Birthday', 'Sweet17', 'Kondangan']
            ]
        ];

        $serviceCategories = collect($categoryConfig)->map(function($config, $slug) {
            // 1. Get Min Price
            $minPrice = \App\Models\Service::where(function($q) use ($config) {
                            $q->where('category', $config['db_category']);
                            if(isset($config['search_keywords'])) {
                                $q->where(function($subQ) use ($config) {
                                    foreach($config['search_keywords'] as $keyword) {
                                        $subQ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                                    }
                                });
                            }
                        })
                        ->min('price') ?? 0;

            // 2. Get Representative Image (Latest Portfolio Item for this category)
            // We need to query portfolio items that are linked to services in this category
            $latestItem = \App\Models\PortfolioItem::whereHas('service', function($q) use ($config) {
                                $q->where('category', $config['db_category']);
                                if(isset($config['search_keywords'])) {
                                    $q->where(function($subQ) use ($config) {
                                        foreach($config['search_keywords'] as $keyword) {
                                            $subQ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                                        }
                                    });
                                }
                            })->latest()->first();

            $image = $latestItem 
                        ? \Illuminate\Support\Facades\Storage::url($latestItem->image_path)
                        : 'https://images.unsplash.com/photo-1522673607200-1645062cd958?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'; // Fallback

            return (object) [
                'slug' => $slug,
                'title' => $config['name'], // Changed from name to title to match view
                'description' => $config['description'],
                'price' => 'Start Rp ' . number_format($minPrice, 0, ',', '.'),
                'image' => $image, // Changed from thumbnail to image to match view
                'link' => route('portfolio.category', $slug)
            ];
        })->values();

        return view('welcome', compact('featuredPortfolio', 'minPrices', 'sliderItems', 'serviceCategories'));
    }

    public function portfolio()
    {
        $items = \App\Models\PortfolioItem::where('show_on_portfolio', true)
                    ->with('service')
                    ->latest()
                    ->get();
        return view('public.portfolio.index', compact('items'));
    }

    public function portfolioCategory($category)
    {
        // Define Categories Map
        $categories = [
            'reguler-event' => [
                'name' => 'Reguler & Event',
                'description' => 'Graduation, Bridesmaid, Party',
                'db_category' => 'Reguler Event/Party',
                'keywords' => ['Graduation', 'Bridesmaid', 'Party']
            ],
            'engagement-siraman' => [
                'name' => 'Engagement & Siraman',
                'description' => 'Special moments before the big day',
                'db_category' => 'Engagement & Siraman',
                'keywords' => ['Engagement', 'Siraman', 'Birthday']
            ],
            'prewedding-maternity' => [
                'name' => 'Prewedding & Maternity',
                'description' => 'Capturing your beautiful journey',
                'db_category' => 'Prewedding & Maternity',
                'keywords' => ['Prewedding', 'Maternity']
            ],
            'wedding' => [
                'name' => 'Wedding',
                'description' => 'Ceremony & Reception',
                'db_category' => 'Wedding',
                'keywords' => ['Wedding', 'Akad', 'Resepsi']
            ]
        ];

        if (!array_key_exists($category, $categories)) {
            abort(404);
        }

        $currentCategory = $categories[$category];
        $keywords = $currentCategory['keywords'];
        $dbCategory = $currentCategory['db_category'];

        // 1. Fetch ALL Items for this Category
        // Logic: Item's service matches DB Category OR Item's service name contains keywords
        $items = \App\Models\PortfolioItem::query()
            ->whereHas('service', function($query) use ($dbCategory, $keywords, $category) {
                $query->where(function($q) use ($dbCategory, $keywords) {
                    $q->where('category', $dbCategory)
                      ->orWhere(function($subQ) use ($keywords) {
                          foreach ($keywords as $keyword) {
                                $subQ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                          }
                      });
                });
                
                // Explicitly exclude Prewedding from Wedding category
                if ($category === 'wedding') {
                    $query->where('name', 'NOT LIKE', '%Prewedding%')
                          ->where('category', '!=', 'Prewedding & Maternity');
                }
            })
            ->with('service')
            ->latest()
            ->get();

        // 2. Fetch ALL Services for this Category (for the Buttons)
        $services = \App\Models\Service::where(function($query) use ($dbCategory, $keywords) {
                $query->where('category', $dbCategory)
                      ->orWhere(function($subQ) use ($keywords) {
                        foreach ($keywords as $keyword) {
                            $subQ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                        }
                    });
            });

        // Explicitly exclude Prewedding from Wedding category services
        if ($category === 'wedding') {
            $services->where('name', 'NOT LIKE', '%Prewedding%')
                     ->where('category', '!=', 'Prewedding & Maternity');
        }

        $services = $services->get();

        return view('public.portfolio.category', compact('currentCategory', 'category', 'items', 'services'));
    }
}
