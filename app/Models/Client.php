<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'package_or_vendor',
        'event_date',
        'event_time',
        'makeup_count',
        'attire_details',
        'accessories',
        'booking_date',
        'transfer_proof_path',
        'created_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'booking_date' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}