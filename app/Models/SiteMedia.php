<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteMedia extends Model
{
    protected $table = 'site_media';

    protected $fillable = [
        'media_key',
        'page_key',
        'page_label',
        'section_key',
        'section_label',
        'slot_key',
        'label',
        'description',
        'asset_type',
        'disk',
        'path',
        'fallback_path',
        'page_url',
        'anchor',
        'original_name',
        'mime_type',
        'size',
        'width',
        'height',
        'recommended_width',
        'recommended_height',
        'alt_text',
        'uploaded_by',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'recommended_width' => 'integer',
            'recommended_height' => 'integer',
            'uploaded_by' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'media_key';
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
