<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'category_id',
        'uuid',
        'name',
        'url',
        'whatsapp',
        'email',
        'phone',
        'facebook',
        'instagram',
        'youtube',
    ];
}
