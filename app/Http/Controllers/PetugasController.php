<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AreaParkir;
use App\Models\TarifParkir;
use App\Models\Kendaraan;
use App\Models\TransaksiParkir;
use App\Models\LogAktivitas;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $parkirAktif = TransaksiParkir::where('status', 'MASUK')->count();
        $selesaiHariIni = TransaksiParkir::where('status', 'KELUAR')->whereDate('waktu_keluar', today())->count();
        $pendapatanHariIni = TransaksiParkir::where('status', 'KELUAR')->whereDate('waktu_keluar', today())->sum('total_bayar');
        $areas = AreaParkir::all();
        return view('petugas.dashboard', compact('parkirAktif', 'selesaiHariIni', 'pendapatanHariIni', 'areas'));
    }

    public function slot()
    {
        $areas = AreaParkir::all();
        $parkirAktif = TransaksiParkir::with('area')->where('status', 'MASUK')->orderByDesc('id')->get();
        return view('petugas.slot', compact('areas', 'parkirAktif'));
    }

    public function transaksi()
    {
        $areas = AreaParkir::all();
        $tarifs = TarifParkir::all();
        $parkirAktif = TransaksiParkir::with(['area', 'tarif'])
            ->where('status', 'MASUK')
            ->orderByDesc('id')
            ->get();
        $riwayatHariIni = TransaksiParkir::with(['area', 'tarif'])
            ->where('status', 'KELUAR')
            ->whereDate('waktu_keluar', today())
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        return view('petugas.transaksi', compact('areas', 'tarifs', 'parkirAktif', 'riwayatHariIni'));
    }

    public function gateIn(Request $request)
    {
        $data = $request->validate([
            'plat_nomor' => ['required', 'string', 'regex:/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{1,3}$/i'],
            'id_tarif' => 'required|exists:tarif_parkir,id',
            'id_area' => 'required|exists:area_parkir,id',
        ], [
            'plat_nomor.regex' => 'Format Plat Nomor tidak valid! Gunakan format resmi Indonesia (Contoh: B 1234 ABC).',
        ]);

        $plat = strtoupper(trim($data['plat_nomor']));
        $area = AreaParkir::findOrFail($data['id_area']);
        if ($area->terisi >= $area->kapasitas) {
            return back()->with('error', "Area {$area->nama_area} sudah penuh!");
        }

        $tarif = TarifParkir::findOrFail($data['id_tarif']);
        $kode = 'SP-' . now()->format('YmdHis') . '-' . rand(10, 99);

        $trx = TransaksiParkir::create([
            'kode_karcis' => $kode,
            'plat_nomor' => $plat,
            'jenis_kendaraan' => $tarif->jenis_kendaraan,
            'id_area' => $area->id,
            'id_tarif' => $tarif->id,
            'waktu_masuk' => now(),
            'status' => 'MASUK',
            'id_petugas' => Auth::id(),
        ]);

        $area->increment('terisi');

        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => "Gate In: {$plat} ({$tarif->jenis_kendaraan}) masuk ke {$area->nama_area} | Karcis: {$kode}",
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('petugas.struk', $trx->id)->with('success', 'Kendaraan berhasil masuk! Silakan cetak karcis.');
    }

    public function gateOut(Request $request, TransaksiParkir $transaksi)
    {
        if ($transaksi->status === 'KELUAR') {
            return back()->with('error', 'Transaksi ini sudah selesai (KELUAR).');
        }

        $waktuKeluar = now();
        $durasiMenit = $transaksi->waktu_masuk->diffInMinutes($waktuKeluar);
        $durasiJam = max(1, (int) ceil($durasiMenit / 60));

        // Cek apakah member aktif
        $member = Kendaraan::where('plat_nomor', $transaksi->plat_nomor)
            ->where('is_member', true)
            ->whereDate('masa_berlaku_member', '>=', today())
            ->first();

        $totalBayar = $member ? 0 : ($durasiJam * $transaksi->tarif->tarif_per_jam);

        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'total_bayar' => $totalBayar,
            'status' => 'KELUAR',
            'id_petugas' => Auth::id(),
        ]);

        if ($transaksi->area && $transaksi->area->terisi > 0) {
            $transaksi->area->decrement('terisi');
        }

        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => "Gate Out: {$transaksi->plat_nomor} | Durasi: {$durasiJam} jam | Total: Rp " . number_format($totalBayar, 0, ',', '.'),
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('petugas.struk', $transaksi->id)->with('success', 'Gate Out berhasil! Silakan cetak struk.');
    }

    public function struk(TransaksiParkir $transaksi)
    {
        $transaksi->load(['area', 'tarif', 'petugas']);
        return view('petugas.struk', compact('transaksi'));
    }
}
