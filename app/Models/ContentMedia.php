<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentMedia extends Model
{
    protected $fillable = [
        'content_id',
        'uploaded_by',
        'path',
        'filename',
        'original_name',
        'mime_type',
        'size',
        'width',
        'height',
        'alt_text',
        'caption',
    ];

    public function content()
    {
        return $this->belongsTo(Blog::class, 'content_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
