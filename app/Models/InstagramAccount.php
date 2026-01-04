<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstagramAccount extends Model
{
    use HasFactory;

    protected $table = 'instagram_accounts';

    protected $fillable = [
        'user_id',
        'access_token',
        'authorization_code',
        'meta_user_id',
        'page_id',
        'account_name',
        'profile_image_url',
        'username',
        'account_type',
        'raw_response',
    ];

    protected $casts = [
        'raw_response' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
