<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price_per_night',
        'capacity',
        'amenities',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_night' => 'decimal:2'
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    // Scope for active room types
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get available rooms count
    public function getAvailableRoomsCountAttribute()
    {
        return $this->rooms()->where('status', 'available')->count();
    }

    // Get occupied rooms count
    public function getOccupiedRoomsCountAttribute()
    {
        return $this->rooms()->where('status', 'occupied')->count();
    }
}