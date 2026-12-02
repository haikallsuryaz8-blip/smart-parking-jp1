<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $fillable = ['plat_nomor', 'jenis_kendaraan', 'pemilik', 'is_member', 'masa_berlaku_member'];
    protected $casts = ['is_member' => 'boolean', 'masa_berlaku_member' => 'date'];
}
