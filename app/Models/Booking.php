<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 
        'service_id', 
        'booking_date', 
        'booking_time', 
        'status', 
        'notes', 
        'address', 
        'phone_number', 
        'district', 
        'shipping_cost', 
        'total_price', 
        'customer_name', 
        'distance',
        'payment_type',
        'remaining_payment',
        'additional_services'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'additional_services' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getAdditionalServicesListAttribute()
    {
        $data = $this->additional_services;
        
        // Handle double-encoded JSON or raw string
        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        if (empty($data) || !is_array($data)) {
            return collect([]);
        }

        // Check format: Is it a list of IDs (Legacy) or Snapshot objects (New)?
        // If first item is array or object, it's new format.
        $firstItem = reset($data);
        if (is_array($firstItem) || is_object($firstItem)) {
            // New Format: Return collection of objects
            return collect($data)->map(function($item) {
                return (object) $item;
            });
        }
        
        // Legacy Format: List of IDs
        return Service::whereIn('id', $data)->get()->map(function($service) {
            // Emulate snapshot structure for consistency
            $service->quantity = 1;
            return $service;
        });
    }
}
