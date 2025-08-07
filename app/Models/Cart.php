<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //
    protected $guarded = [];
    protected $table = 'carts';
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
    /**
     * Get the products associated with the cart.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'cart_items', 'cart_id', 'product_id')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
    
    public function total()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

}
