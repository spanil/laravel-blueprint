<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Page extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'slug', 'description',  'image', 'meta_title','meta_description'];
    protected static function booted()
    {
        static::creating(function ($page) {
            $page->slug = Str::slug($page->title);
    });

        static::updating(function ($page) {
            $page->slug = Str::slug($page->title);
        });        
    }

    
}
