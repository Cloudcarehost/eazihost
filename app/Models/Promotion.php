<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'content_promotions';

    protected $fillable = ['name', 'title', 'description', 'image_path', 'cta_text', 'cta_url', 'starts_at', 'ends_at', 'is_active', 'priority'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean'];

    public function placements()
    {
        return $this->hasMany(PromotionPlacement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($dates) => $dates->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($dates) => $dates->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }
}
