<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'tag', 'tagline', 'title', 'subtitle', 'badge',
        'bg_color', 'img', 'caption', 'dark', 'is_active', 'sort_order'
    ];
    protected $casts = ['dark' => 'boolean', 'is_active' => 'boolean'];
}