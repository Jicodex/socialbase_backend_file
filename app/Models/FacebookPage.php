<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacebookPage extends Model
{
    protected $fillable = [
        'user_id',
        'page_id',
        'page_name',
        'page_access_token',
        'category',
        'profile_image_url',
        'is_active',
        'raw_response',
    ];

    protected $casts = [
        'raw_response' => 'array',
        'is_active' => 'boolean',
    ];
}
