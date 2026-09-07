<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentFeedback extends Model
{
    protected $table = 'content_feedback';

    protected $fillable = ['blog_id', 'visitor_hash', 'is_helpful', 'reason'];

    protected $casts = ['is_helpful' => 'boolean'];
}
