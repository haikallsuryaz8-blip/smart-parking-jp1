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
            'nama_lengkap' => 'Administrator Sistem',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        $petugasList = [];
        $petugasList[] = User::create([
            'username' => 'petugas',
            'nama_lengkap' => 'Raffa Petugas Gate 1',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'status_aktif' => true,
        ]);
        for ($i = 2; $i <= 5; $i++) {
            $petugasList[] = User::create([
                'username' => "petugas{$i}",
                'nama_lengkap' => "Petugas Gate {$i}",
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'status_aktif' => true,
            ]);
        }

        User::create([
            'username' => 'owner',
            'nama_lengkap' => 'Kepala Sekolah / Owner',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
            'status_aktif' => true,
        ]);

        $tMotor = TarifParkir::create(['jenis_kendaraan' => 'Motor', 'tarif_per_jam' => 2000, 'keterangan' => 'Roda 2 / Sepeda Motor']);
        $tMobil = TarifParkir::create(['jenis_kendaraan' => 'Mobil', 'tarif_per_jam' => 5000, 'keterangan' => 'Roda 4 / Sedan / MPV']);
        $tLain = TarifParkir::create(['jenis_kendaraan' => 'Lainnya', 'tarif_per_jam' => 8000, 'keterangan' => 'Box / Truk / Bus']);
        $tarifs = [$tMotor, $tMobil, $tLain];

        $areaA = AreaParkir::create(['nama_area' => 'Zona A - Gedung Utama (Motor)', 'kapasitas' => 100, 'terisi' => 0]);
        $areaB = AreaParkir::create(['nama_area' => 'Zona B - Halaman Depan (Mobil)', 'kapasitas' => 50, 'terisi' => 0]);
        $areaC = AreaParkir::create(['nama_area' => 'Zona C - VIP & Tamu', 'kapasitas' => 25, 'terisi' => 0]);
        $areas = [$areaA, $areaB, $areaC];

        $plats = [];
        for ($k = 1; $k <= 30; $k++) {
            $plat = sprintf('B %04d %s', 1000 + $k * 37, chr(65 + ($k % 20)) . chr(66 + ($k % 18)) . 'P');
            $jenis = $tarifs[$k % 3]->jenis_kendaraan;
            Kendaraan::create([
                'plat_nomor' => $plat,
                'jenis_kendaraan' => $jenis,
                'pemilik' => $k <= 5 ? "Member JP1 #{$k}" : "Pengunjung #{$k}",
                'is_member' => $k <= 5,
                'masa_berlaku_member' => $k <= 5 ? now()->addMonths(6)->toDateString() : null,
            ]);
            $plats[] = $plat;
        }

        // Seed 100 transaksi & 100 log aktivitas
        for ($t = 1; $t <= 100; $t++) {
            $tarif = $tarifs[$t % 3];
            $area = $areas[$t % 3];
            $petugas = $petugasList[$t % count($petugasList)];
            $plat = $plats[$t % count($plats)];
            $isMasuk = $t > 85; // 15 masih MASUK, 85 sudah KELUAR
            $masuk = now()->subDays(rand(0, 14))->subHours(rand(1, 10));
            $durasi = rand(1, 5);
            $keluar = $isMasuk ? null : (clone $masuk)->addHours($durasi);
            $total = $isMasuk ? 0 : ($durasi * $tarif->tarif_per_jam);
            $kode = sprintf('SP-%s-%03d', $masuk->format('Ymd'), $t);

            TransaksiParkir::create([
                'kode_karcis' => $kode,
                'plat_nomor' => $plat,
                'jenis_kendaraan' => $tarif->jenis_kendaraan,
                'id_area' => $area->id,
                'id_tarif' => $tarif->id,
                'waktu_masuk' => $masuk,
                'waktu_keluar' => $keluar,
                'durasi_jam' => $isMasuk ? 0 : $durasi,
                'total_bayar' => $total,
                'status' => $isMasuk ? 'MASUK' : 'KELUAR',
                'id_petugas' => $petugas->id,
            ]);

            if ($isMasuk) {
                $area->increment('terisi');
            }

            $statusText = $isMasuk ? 'MASUK' : "KELUAR (Bayar: Rp " . number_format($total, 0, ',', '.') . ")";
            LogAktivitas::create([
                'id_user' => $petugas->id,
                'aktivitas' => "Transaksi Parkir | Plat: {$plat} | Status: {$statusText} | Karcis: {$kode}",
                'waktu_aktivitas' => $keluar ?? $masuk,
            ]);
        }

        LogAktivitas::create([
            'id_user' => $admin->id,
            'aktivitas' => 'Inisialisasi 100 data transaksi & log aktivitas Smart Parking',
            'waktu_aktivitas' => now(),
        ]);
    }
}
