<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
   protected $fillable = [
        'instagram_account_id',
        'post_type',
        'caption',
        'likes',
        'comments',
        'posted_at',
    ];
}
