<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table= "orders"; 

    protected $fillable = ['customer_id','payment_method','location','total','status'];

    public function items()
    { 
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class,'customer_id');
    }
    public function cake(){
        return $this->belongsTo(Cake::class);
    }
}
