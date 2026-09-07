<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAudience extends Model
{
    protected $fillable = ['name', 'slug', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function content()
    {
        return $this->belongsToMany(Blog::class, 'blog_content_audience');
    }
}
