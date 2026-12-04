<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalContent extends Model
{
    protected $fillable = [
        'section',
        'title',
        'subtitle',
        'content',
        'source',
        'image',
        'sort_order',
    ];
}
