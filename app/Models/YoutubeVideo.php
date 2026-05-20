<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YoutubeVideo extends Model
{
    protected $fillable = ['youtube_id', 'title', 'channel', 'avatar', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}