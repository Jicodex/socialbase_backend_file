<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialResult extends Model
{
    protected $fillable = [
        'instagram_account_id',
        'editorial_type',
        'result',
    ];

    protected $casts = [
        'result' => 'array',
    ];
}
