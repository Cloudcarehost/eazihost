<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionPlacement extends Model
{
    protected $fillable = ['promotion_id', 'slot_key', 'content_type', 'blog_id', 'category_id', 'content_audience_id'];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function events()
    {
        return $this->hasMany(PromotionEvent::class);
    }
}
