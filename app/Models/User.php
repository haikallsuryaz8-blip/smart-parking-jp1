<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username', 'nama_lengkap', 'password', 'role', 'status_aktif'];
    protected $hidden = ['password'];
    protected $casts = ['status_aktif' => 'boolean'];
}
