@extends('layouts.app')
@section('title', 'Rekap Transaksi (Owner)')
@section('content')
<div class="bg-white p-5 rounded-2xl border border-slate-200 mb-6 no-print">
    <form method="GET" class="flex flex-wrap items-end gap-3 text-xs">
        <div>
            <label class="block font-semibold text-slate-600 mb-1">Tanggal Awal</label>
            <input type="date" name="tgl_awal" value="{{ $tglAwal }}" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
        </div>
        <div>
            <label class="block font-semibold text-slate-600 mb-1">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" value="{{ $tglAkhir }}" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Tampilkan Rekap</button>
        <button type="button" onclick="window.print()" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl">
            <i class="fa-solid fa-print mr-1"></i> Cetak Laporan
        </button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Total Pendapatan</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Total Transaksi</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalKendaraan }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Selesai (Keluar)</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalSelesai }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Masih Parkir</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $totalAktif }}</p>
    </div>
</div>

<div class="bg-white p-5 rounded-2xl border border-slate-200 overflow-x-auto">
    <h3 class="text-sm font-bold text-slate-900 mb-4">Rekap Transaksi Periode {{ \Carbon\Carbon::parse($tglAwal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tglAkhir)->format('d/m/Y') }}</h3>
    <table class="w-full text-xs text-left">
        <thead class="bg-slate-50 text-slate-500 uppercase">
            <tr><th class="p-3">Karcis</th><th class="p-3">Plat Nomor</th><th class="p-3">Area</th><th class="p-3">Masuk</th><th class="p-3">Keluar</th><th class="p-3">Durasi</th><th class="p-3">Total</th><th class="p-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($transaksis as $t)
            <tr>
                <td class="p-3 font-mono">{{ $t->kode_karcis }}</td>
                <td class="p-3 font-mono font-bold">{{ $t->plat_nomor }}</td>
                <td class="p-3">{{ $t->area->nama_area ?? '-' }}</td>
                <td class="p-3">{{ $t->waktu_masuk->format('d/m H:i') }}</td>
                <td class="p-3">{{ $t->waktu_keluar ? $t->waktu_keluar->format('d/m H:i') : '-' }}</td>
                <td class="p-3">{{ $t->durasi_jam }} Jam</td>
                <td class="p-3 font-bold text-emerald-700">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $t->status === 'KELUAR' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $t->status }}</span></td>
            </tr>
            @empty
            <tr><td colspan="8" class="p-4 text-center text-slate-400">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
