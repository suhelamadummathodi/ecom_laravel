<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $guarded = [];
    protected $table = 'categories';
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    /**
     * Check if the category is active.
     *
     * @return bool
     */
    public function scopeStatus($query, $status = true)
    {
        return $query->where('is_active', $status);
    }
}
