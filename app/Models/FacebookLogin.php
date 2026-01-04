<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacebookLogin extends Model
{
    protected $fillable = ['user_id', 'user_access_token'];
}
