<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Cake extends Model
{
    use HasFactory; 
    protected $table="cakes"; 
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'status'
    ];
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function reviews(){
        return $this->hasMany(Review::class); 
    }
    
}
