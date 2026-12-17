<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = "cartitems"; 
    protected $fillable = [
        'cart_id',
        'user_id',
        'cake_id',
        'quantity',
        'unit_price',
    ];
    public function cake(){
        return $this->belongsTo(Cake::class);
    }
    public function cart(){
        return $this->belongsTo(Cart::class);
    }

}
