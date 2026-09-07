<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentSearchEvent extends Model
{
    protected $fillable = ['content_type', 'query', 'results_count', 'visitor_hash'];
}
