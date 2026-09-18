<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentPlacement extends Model
{
    protected $fillable = ['blog_id', 'surface', 'slot', 'position', 'starts_at', 'ends_at', 'is_active'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean'];

    public function content()
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}
