<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReviewImage extends Model
{
    //
    protected $guarded = [];
    protected $table = 'product_review_images';

    public function productReview()
    {
        return $this->belongsTo(ProductReview::class);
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
