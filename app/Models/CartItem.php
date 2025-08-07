<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    //
    protected $guarded = [];
    protected $table = 'cart_items';

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
    public function product()

    {
        return $this->belongsTo(Product::class);
    }
    /**
     * Calculate the total price for the cart item.
     *
     * @return float
     */
    public function totalPrice()
    {
        return $this->price * $this->quantity;

    }
}
