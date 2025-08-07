<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //
    protected $guarded = [];
    protected $table = 'order_items';
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);    
    }
    /**
     * Calculate the total price for the order item.
     *
     * @return float
     */
    public function totalPrice()
    {
        return $this->price * $this->quantity;
    }
}           
