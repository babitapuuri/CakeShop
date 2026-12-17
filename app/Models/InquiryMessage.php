<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InquiryMessage extends Model
{
    protected $fillable = ['inquiry_id','user_id','is_admin','message'];
    public function inquiry(){
        return $this->belongsTo(Inquiry::class); 
    }
    public function user(){
        return $this->belongsTo(User::class); 
    }
}
