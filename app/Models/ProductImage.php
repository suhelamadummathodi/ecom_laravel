<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    //
    protected $guarded = [];
    protected $table = 'product_images';    

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    /**
     * Get the full path of the image.
     *
     * @return string
     */
    public function getFullPathAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
    
}
