<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SocialMediaSetting extends Model
{
    protected $fillable = ['platform', 'handle', 'url', 'page_name', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}