@extends('layouts.app')
@section('title', 'Dashboard Kasir')
@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Pendapatan Hari Ini</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Kendaraan Sedang Parkir</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $parkirAktif }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Transaksi Selesai Hari Ini</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $selesaiHariIni }}</p>
    </div>
</div>

<div class="bg-white p-6 rounded-2xl border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
    <div>
        <h3 class="text-base font-bold text-slate-900">Loket Kasir & Gate Parkir Aktif</h3>
        <p class="text-xs text-slate-500 mt-1">Kelola kendaraan masuk (Gate In), keluar (Gate Out), dan cetak struk QR Code.</p>
    </div>
    <a href="{{ route('petugas.transaksi') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs whitespace-nowrap">
        Buka Transaksi Masuk & Keluar &rarr;
    </a>
</div>
@endsection
