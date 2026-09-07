<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentViewEvent extends Model
{
    protected $fillable = ['blog_id', 'visitor_hash', 'viewed_on', 'viewed_at'];

    protected $casts = ['viewed_on' => 'date', 'viewed_at' => 'datetime'];
}
