<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentSlugRedirect extends Model
{
    protected $fillable = ['blog_id', 'type', 'old_slug'];

    public function content()
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}
