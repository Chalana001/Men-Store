<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model{

    use HasFactory;
    
    protected $fillable = ['name', 'image', 'price', 'description', 'featured', 'category_id', 'brand_id'];

    public function scopeFeatured($query){
        return $query->where('featured', 1);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function brand() {
        return $this->belongsTo(Brand::class);
    }
}
