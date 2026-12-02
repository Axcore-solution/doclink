<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = ['name', 'gym_name', 'email', 'phone', 'message', 'contacted_at'];

    protected $casts = [
        'contacted_at' => 'datetime',
    ];
}
