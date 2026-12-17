<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['user_id','cake_id','subject','status']; 
    public function messages(){
        return $this->hasMany(InquiryMessage::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function lastMessage(){
        return $this->hasOne(InquiryMessage::class)->latest(); 
    }
    public function cake(){
        return $this->belongsTo(Cake::class);
    }
}
