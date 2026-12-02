<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiParkir;

class OwnerController extends Controller
{
    public function rekap(Request $request)
    {
        $tglAwal = $request->get('tgl_awal', now()->startOfMonth()->toDateString());
        $tglAkhir = $request->get('tgl_akhir', now()->toDateString());

        $transaksis = TransaksiParkir::with(['area', 'tarif', 'petugas'])
            ->whereBetween('waktu_masuk', [$tglAwal . ' 00:00:00', $tglAkhir . ' 23:59:59'])
            ->orderByDesc('waktu_masuk')
            ->get();

        $totalPendapatan = $transaksis->where('status', 'KELUAR')->sum('total_bayar');
        $totalKendaraan = $transaksis->count();
        $totalSelesai = $transaksis->where('status', 'KELUAR')->count();
        $totalAktif = $transaksis->where('status', 'MASUK')->count();

        return view('owner.rekap', compact('transaksis', 'tglAwal', 'tglAkhir', 'totalPendapatan', 'totalKendaraan', 'totalSelesai', 'totalAktif'));
    }
}
