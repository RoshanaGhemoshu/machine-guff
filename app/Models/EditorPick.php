<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorPick extends Model
{
    protected $fillable = ['article_id', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}