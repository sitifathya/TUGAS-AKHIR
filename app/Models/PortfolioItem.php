<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = ['title', 'description', 'service_id', 'image_path', 'is_featured', 'makeup_look', 'show_on_portfolio'];

    protected $casts = [
        'is_featured' => 'boolean',
        'show_on_portfolio' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
