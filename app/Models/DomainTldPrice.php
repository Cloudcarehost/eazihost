<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DomainTldPrice extends Model
{
    protected $fillable = [
        'tld',
        'currency_code',
        'register_price',
        'pricing_json',
        'is_active',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'register_price' => 'decimal:4',
            'pricing_json' => 'array',
            'is_active' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }
}
