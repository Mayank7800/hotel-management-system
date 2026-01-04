<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'number_of_guests',
        'total_amount',
        'status',
        'special_requests'
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'booking_service')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }

    public function calculateTotalAmount()
    {
        $nights = $this->check_in_date->diffInDays($this->check_out_date);
        $roomCost = $this->room->roomType->price_per_night * $nights;
        
        $servicesCost = $this->services->sum(function($service) {
            return $service->pivot->price * $service->pivot->quantity;
        });

        return $roomCost + $servicesCost;
    }
}