<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    public function restaurant()
{
    return $this->belongsTo(Restaurant::class);
}
    protected $fillable = [
        'restaurant_id',
        'food_category_id',
        'name',
        'price',
        'description',
        'status',
        'image', 
    ];

    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class);
    }
}
