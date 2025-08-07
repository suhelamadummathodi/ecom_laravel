<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $guarded = [];
    protected $table = 'products';

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class); 
    }
    /**
     * Check if the product is in stock.
     *
     * @return bool
     */
    public function isInStock()
    {
        return $this->stock > 0;    
    }

    public function scopeIsActive($query)
    {
        return $query->where('is_active', true);
    }
    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    
}

