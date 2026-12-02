<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    public $timestamps = false;
    protected $fillable = ['id_user', 'aktivitas', 'waktu_aktivitas'];
    protected $casts = ['waktu_aktivitas' => 'datetime'];

    public function user() { return $this->belongsTo(User::class, 'id_user'); }
}
