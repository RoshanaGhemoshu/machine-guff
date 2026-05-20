<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'category',
        'brand',
        'brand_color',
        'title',
        'slug',
        'excerpt',
        'body',
        'faqs',
        'thumbnail',
        'img_color',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'faqs'         => 'array',
        'is_featured'  => 'boolean',
        'published_at' => 'date',
    ];

    public function reviews()
{
    return $this->hasMany(Review::class);
}
}