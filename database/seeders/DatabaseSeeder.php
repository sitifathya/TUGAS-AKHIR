<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\PortfolioItem;
use App\Models\Booking;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'is_admin' => true,
            ]
        );

        // 2. Create Regular User
        $user = User::firstOrCreate(
            ['email' => 'jane@example.com'],
            [
                'name' => 'Jane Doe',
                'password' => bcrypt('password'),
                'is_admin' => false,
            ]
        );

        // 3. Create Services
        // 3. Create Services
        $services = [
            // --- WEDDING ---
            [
                'name' => 'Wedding (Akad & Resepsi)',
                'price' => 1500000,
                'category' => 'Wedding',
                'description' => "Makeup Akad & Resepsi (Flawless/Bold)\nHairdo / Hijab Styling Modern\nFree Melati / Bunga Segar\nFree Softlens Premium\nRetouch Makeup 1x",
                'duration_minutes' => 180,
                'status' => 'active',
            ],
            [
                'name' => 'Wedding (Akad Only)',
                'price' => 800000,
                'category' => 'Wedding',
                'description' => "Makeup Akad Nikah (Flawless/Bold)\nHairdo / Hijab Styling Modern\nFree Melati / Bunga Segar\nFree Softlens Premium",
                'duration_minutes' => 120,
                'status' => 'active',
            ],
             [
                'name' => 'Wedding (Resepsi Only)',
                'price' => 1000000,
                'category' => 'Wedding',
                'description' => "Makeup Resepsi (Flawless/Bold)\nHairdo / Hijab Styling Modern\nFree Melati / Bunga Segar\nFree Softlens Premium\nRetouch Makeup 1x",
                'duration_minutes' => 120,
                'status' => 'active',
            ],

            // --- PREWEDDING & MATERNITY ---
            [
                'name' => 'Prewedding Outdoor',
                'price' => 450000,
                'category' => 'Prewedding & Maternity',
                'description' => "Makeup Tahan Lama untuk Outdoor\nHijabdo/Hairdo Simpel\nTouch-up Kit",
                'duration_minutes' => 120,
                'status' => 'active',
            ],
            [
                'name' => 'Prewedding Studio',
                'price' => 400000,
                'category' => 'Prewedding & Maternity',
                'description' => "Makeup Flawless Studio\nHijabdo/Hairdo Simpel\nStandby selama sesi foto (max 2 jam)",
                'duration_minutes' => 90,
                'status' => 'active',
            ],
             [
                'name' => 'Maternity Shoot',
                'price' => 400000,
                'category' => 'Prewedding & Maternity',
                'description' => "Makeup Natural Glowing\nHijabdo/Hairdo Simpel\nMembuat aura bumil semakin terpancar",
                'duration_minutes' => 90,
                'status' => 'active',
            ],

            // --- ENGAGEMENT & SIRAMAN ---
            [
                'name' => 'Engagement (Lamaran)',
                'price' => 350000,
                'category' => 'Engagement & Siraman', 
                'description' => "Makeup Lamaran (Natural/Soft Bold)\nHairdo / Hijab Styling\nLong Lasting Complexion",
                'duration_minutes' => 90,
                'status' => 'active',
            ],
            [
                'name' => 'Siraman / Pengajian',
                'price' => 350000,
                'category' => 'Engagement & Siraman',
                'description' => "Makeup Syahdu & Fresh\nHairdo / Hijab Styling (Rapi & Sopan)\nLong Lasting",
                'duration_minutes' => 90,
                'status' => 'active',
            ],

            // --- REGULER (EVENT/PARTY) ---
            [
                'name' => 'Graduation (Wisuda)',
                'price' => 250000,
                'category' => 'Reguler Event/Party',
                'description' => "Makeup Wisuda (Fresh & Awet)\nSimple Hairdo / Hijab Do\nFree Fake Lashes",
                'duration_minutes' => 60,
                'status' => 'active',
            ],
            [
                'name' => 'Bridesmaid',
                'price' => 250000,
                'category' => 'Reguler Event/Party',
                'description' => "Makeup Seragam Bridesmaid\nSimple Hairdo / Hijab Do\nFree Fake Lashes",
                'duration_minutes' => 60,
                'status' => 'active',
            ],
            [
                'name' => 'Party / Promnight',
                'price' => 250000,
                'category' => 'Reguler Event/Party',
                'description' => "Makeup Pesta (Glam/Bold)\nSimple Hairdo / Hijab Do\nFree Fake Lashes",
                'duration_minutes' => 60,
                'status' => 'active',
            ],
             [
                'name' => 'Birthday',
                'price' => 250000,
                'category' => 'Reguler Event/Party',
                'description' => "Makeup Birthday (Sweet 17/Mature)\nSimple Hairdo / Hijab Do\nFree Fake Lashes",
                'duration_minutes' => 60,
                'status' => 'active',
            ],

            // --- ADDITIONAL (LAYANAN TAMBAHAN) ---
            [
                'name' => 'Trial Makeup',
                'price' => 350000,
                'category' => 'Additional',
                'description' => "Sesi percobaan makeup sebelum hari H untuk memastikan look yang diinginkan.",
                'duration_minutes' => 120,
                'status' => 'active',
            ],
            [
                'name' => 'Hair Styling (Reguler)',
                'price' => 150000,
                'category' => 'Additional',
                'description' => "Penataan rambut simple/modern untuk acara reguler.",
                'duration_minutes' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Hijab Styling (Reguler)',
                'price' => 100000,
                'category' => 'Additional',
                'description' => "Kreasi hijab rapi dan cantik untuk acara reguler.",
                'duration_minutes' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Request Softlens Minus',
                'price' => 50000,
                'category' => 'Additional',
                'description' => "Tambahan softlens dengan minus (harap info ukuran).",
                'duration_minutes' => 0,
                'status' => 'active',
            ],
            [
                'name' => 'Charge Standby / Jam',
                'price' => 50000,
                'category' => 'Additional',
                'description' => "Biaya tunggu per jam di luar paket.",
                'duration_minutes' => 60,
                'status' => 'active',
                'is_hourly' => true,
            ],
             [
                'name' => 'Retouch Makeup',
                'price' => 150000,
                'category' => 'Additional',
                'description' => "Perbaikan makeup di tengah acara.",
                'duration_minutes' => 30,
                'status' => 'active',
            ],
        ];

        foreach ($services as $svc) {
            Service::updateOrCreate(
                ['name' => $svc['name']],
                $svc
            );
        }

        // 4. Create Portfolio Items (Optional: Check if exist before creating to avoid flooding)
        if (PortfolioItem::count() == 0) {
            $bridalService = Service::where('name', 'Wedding (Akad & Resepsi)')->first();
            $partyService = Service::where('name', 'Party / Promnight')->first();
            $bridesmaidService = Service::where('name', 'Bridesmaid')->first();

            if ($bridalService) {
                PortfolioItem::create([
                    'title' => 'Radiant Bride',
                    'description' => 'Soft glam look for a summer garden wedding.',
                    'image_path' => 'portfolio/sample1.jpg',
                    'service_id' => $bridalService->id,
                ]);
            }
            
            if ($partyService) {
                PortfolioItem::create([
                    'title' => 'Evening Elegance',
                    'description' => 'Smokey eye look for an evening reception.',
                    'image_path' => 'portfolio/sample2.jpg',
                    'service_id' => $partyService->id,
                ]);
            }

            if ($bridesmaidService) {
                PortfolioItem::create([
                    'title' => 'Natural Glow',
                    'description' => 'Minimalist look enhancing natural features.',
                    'image_path' => 'portfolio/sample3.jpg',
                    'service_id' => $bridesmaidService->id,
                ]);
            }
        }
        
        // 5. Create Bookings (Optional)
        // ... omitted to keep it clean, or keep existing if needed but wrapped in check
    }
}
