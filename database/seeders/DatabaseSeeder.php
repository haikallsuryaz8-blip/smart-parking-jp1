<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\TarifParkir;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\TransaksiParkir;
use App\Models\LogAktivitas;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'username' => 'admin',
            'nama_lengkap' => 'Haikal Administrator',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        $petugas = User::create([
            'username' => 'petugas',
            'nama_lengkap' => 'Raffa Petugas Gate',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'status_aktif' => true,
        ]);

        User::create([
            'username' => 'owner',
            'nama_lengkap' => 'Kepala Sekolah / Owner',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
            'status_aktif' => true,
        ]);

        $tMotor = TarifParkir::create(['jenis_kendaraan' => 'Motor', 'tarif_per_jam' => 2000, 'keterangan' => 'Roda 2 / Sepeda Motor']);
        $tMobil = TarifParkir::create(['jenis_kendaraan' => 'Mobil', 'tarif_per_jam' => 5000, 'keterangan' => 'Roda 4 / Sedan / MPV']);
        TarifParkir::create(['jenis_kendaraan' => 'Lainnya', 'tarif_per_jam' => 8000, 'keterangan' => 'Box / Truk / Bus']);

        $areaA = AreaParkir::create(['nama_area' => 'Zona A - Gedung Utama (Motor)', 'kapasitas' => 100, 'terisi' => 1]);
        $areaB = AreaParkir::create(['nama_area' => 'Zona B - Halaman Depan (Mobil)', 'kapasitas' => 50, 'terisi' => 1]);
        AreaParkir::create(['nama_area' => 'Zona C - VIP & Tamu', 'kapasitas' => 25, 'terisi' => 0]);

        Kendaraan::create([
            'plat_nomor' => 'B 1246 JP',
            'jenis_kendaraan' => 'Motor',
            'pemilik' => 'Haikal Suryadarmansyah (XII RPL)',
            'is_member' => true,
            'masa_berlaku_member' => now()->addMonths(6)->toDateString(),
        ]);

        Kendaraan::create([
            'plat_nomor' => 'B 8899 SMK',
            'jenis_kendaraan' => 'Mobil',
            'pemilik' => 'Guru / Staff TU JP1',
            'is_member' => true,
            'masa_berlaku_member' => now()->addMonths(12)->toDateString(),
        ]);

        TransaksiParkir::create([
            'kode_karcis' => 'SP-' . now()->format('Ymd') . '-001',
            'plat_nomor' => 'B 1246 JP',
            'jenis_kendaraan' => 'Motor',
            'id_area' => $areaA->id,
            'id_tarif' => $tMotor->id,
            'waktu_masuk' => now()->subHours(2),
            'status' => 'MASUK',
            'id_petugas' => $petugas->id,
        ]);

        TransaksiParkir::create([
            'kode_karcis' => 'SP-' . now()->format('Ymd') . '-002',
            'plat_nomor' => 'B 4321 XYZ',
            'jenis_kendaraan' => 'Mobil',
            'id_area' => $areaB->id,
            'id_tarif' => $tMobil->id,
            'waktu_masuk' => now()->subHours(3),
            'waktu_keluar' => now()->subHour(),
            'durasi_jam' => 2,
            'total_bayar' => 10000,
            'status' => 'KELUAR',
            'id_petugas' => $petugas->id,
        ]);

        LogAktivitas::create([
            'id_user' => $admin->id,
            'aktivitas' => 'Inisialisasi sistem Smart Parking SMK Jakarta Pusat 1',
            'waktu_aktivitas' => now(),
        ]);
    }
}
