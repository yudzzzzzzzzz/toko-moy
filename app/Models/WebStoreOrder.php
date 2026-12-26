<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebStoreOrder extends Model
{
    use HasFactory;

    protected $table = 'web_store_orders';

    protected $fillable = [
        'user_email',
        'notes',
        'total_price',
        'payment_status',
        'payment_proof',
        'admin_notes',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}