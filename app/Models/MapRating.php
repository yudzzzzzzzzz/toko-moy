<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MapRating extends Model {
    use HasFactory;
    protected $table = 'map_ratings';
    protected $fillable = ['user_email', 'location_link', 'account_count', 'price', 'photos', 'status'];
}