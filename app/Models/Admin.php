<?php

namespace App\Models;

use App\Models\User;

class Admin extends User
{
    protected $table = 'users';

    // Scoping khusus admin
    protected static function booted()
    {
        static::addGlobalScope('admin', function ($query) {
            $query->where('role', 'admin');
        });
    }
}
