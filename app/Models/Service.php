<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'category', 'description', 'price', 'duration_minutes', 'status', 'is_hourly'];

    protected $casts = [
        'is_hourly' => 'boolean',
    ];

    public function portfolioItems()
    {
        return $this->hasMany(PortfolioItem::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getThumbnailAttribute()
    {
        // First look for a portfolio item linked to this service
        $item = $this->portfolioItems()->latest()->first();
        if ($item) {
            return \Illuminate\Support\Facades\Storage::url($item->image_path);
        }
        
        // Fallback placeholder based on category (optional could be expanded)
        return 'https://images.unsplash.com/photo-1522673607200-1645062cd958?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80';
    }

    public function getPortfolioCategorySlugAttribute()
    {
        $cat = $this->category;
        
        // Map Database Category to Portfolio Route Category
        if ($cat === 'Reguler Event/Party') return 'reguler-event';
        if ($cat === 'Prewedding & Maternity') return 'prewedding-maternity';
        if ($cat === 'Engagement & Siraman') return 'engagement-siraman';
        
        // Legacy Support / Fallback
        if ($cat === 'Reguler') return 'reguler-event';
        if ($cat === 'Prewedding') return 'prewedding-maternity';

         // Check name for engagement/siraman since they might be categorized as Reguler or have their own
        if (stripos($this->name, 'Engagement') !== false || stripos($this->name, 'Siraman') !== false) {
             return 'engagement-siraman';
        }
        
        return 'wedding'; // Default fallback
    }

    public function getPortfolioSubcategorySlugAttribute()
    {
        $name = strtolower($this->name);
        
        if (str_contains($name, 'graduation') || str_contains($name, 'wisuda')) return 'graduation';
        if (str_contains($name, 'bridesmaid')) return 'bridesmaid';
        if (str_contains($name, 'party') || str_contains($name, 'prom')) return 'party';
        if (str_contains($name, 'prewedding')) return 'prewedding';
        if (str_contains($name, 'maternity') || str_contains($name, 'hamil')) return 'maternity';
        if (str_contains($name, 'engagement') || str_contains($name, 'lamaran')) return 'engagement';
        if (str_contains($name, 'siraman')) return 'siraman';
        if (str_contains($name, 'birthday') || str_contains($name, 'ulang tahun')) return 'birthday';
        
        return null; // No specific subcategory
    }
}
