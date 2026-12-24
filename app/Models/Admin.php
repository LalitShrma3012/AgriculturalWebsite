<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        'name',
        'admin_id',
        'password'
    ];

    protected $hidden = [];
}