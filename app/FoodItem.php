<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    protected $table = 'food_items';

    protected $fillable = [
        'title',
        'description',
        'image_url',
        'price',
        'category_id',
        'is_featured',
    ];

   
    /**
     * Get the category this food item belongs to.
     */
    public function category()
    {
        return $this->belongsTo(FoodCategory::class);
    }
}