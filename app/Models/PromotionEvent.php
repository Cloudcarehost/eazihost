<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionEvent extends Model
{
    protected $fillable = ['promotion_placement_id', 'event_type', 'visitor_hash', 'blog_id'];
}
