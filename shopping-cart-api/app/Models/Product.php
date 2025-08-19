<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory ;
    protected $fillables = [
        "name",
        "description",
        "price",
        "image_url",
        "stock_quantity",
        "is_active"
    ];
    protected $casts = [
        "price"=>"decimal:2",
        "is_active"=>"boolean",
    ];

    public function cardItems(){
        return $this->hasMany(CartItem::class);
    }
}
