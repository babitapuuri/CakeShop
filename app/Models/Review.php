<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table="reviews"; 
    protected $fillable = [
        'customer_id',
        'cake_id',
        'rating',
        'comment',
    ];
    public function customer(){
        return $this->belongsTo(User::class);
    }
    public function cake(){
        return $this->belongsTo(Cake::class); 
    }

}
