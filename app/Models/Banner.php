<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;
    protected $fillable = ['title',  'order',  'image', 'status','link'];
    protected static function booted()
    {
        static::creating(function ($Banner) {          
            $Banner->order = Banner::max('order') + 1;
    });              
    }

    
}
