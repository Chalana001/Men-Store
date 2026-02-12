<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model {
    protected $fillable = ['user_id'];

    public function items()
    {
        // Cart එකක Items ගොඩක් තියෙන්න පුළුවන්
        return $this->hasMany(CartItem::class);
    }
}
