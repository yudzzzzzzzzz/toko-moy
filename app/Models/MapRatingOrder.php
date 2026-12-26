<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MapRatingOrder extends Model
{
    use HasFactory;

    protected $table = 'map_rating_orders';

    protected $fillable = [
        'user_email',
        'location_link',
        'rating_count',
        'total_price',
        'notes', // BARU: Untuk catatan opsional
        'payment_status',
        'payment_proof',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}