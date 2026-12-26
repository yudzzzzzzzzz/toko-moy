<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GmailAccount extends Model
{
    use HasFactory;

    protected $table = 'gmail_accounts';

    protected $fillable = [
        'email',
        'nama',
        'password',
        'status',
        'pengirim',
        'saldo',
        'ip_address',
        'admin_notes',
        'storan_status',
        'reset_token',
        'reset_expires_at',
    ];
}