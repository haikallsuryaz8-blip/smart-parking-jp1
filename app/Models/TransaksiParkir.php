<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiParkir extends Model
{
    protected $table = 'transaksi_parkir';
    protected $fillable = [
        'kode_karcis', 'plat_nomor', 'jenis_kendaraan', 'id_area', 'id_tarif',
        'waktu_masuk', 'waktu_keluar', 'durasi_jam', 'total_bayar', 'status', 'id_petugas'
    ];
    protected $casts = ['waktu_masuk' => 'datetime', 'waktu_keluar' => 'datetime'];

    public function area() { return $this->belongsTo(AreaParkir::class, 'id_area'); }
    public function tarif() { return $this->belongsTo(TarifParkir::class, 'id_tarif'); }
    public function petugas() { return $this->belongsTo(User::class, 'id_petugas'); }
}
