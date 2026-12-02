@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Pendapatan Hari Ini</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Kendaraan Sedang Parkir</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $parkirAktif }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Total Area Parkir</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalArea }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase">Kendaraan Terdaftar</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalKendaraan }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Ketersediaan Slot Area Parkir</h3>
        <div class="space-y-3">
            @foreach($areas as $a)
                @php $sisa = max(0, $a->kapasitas - $a->terisi); $pct = $a->kapasitas > 0 ? round(($a->terisi / $a->kapasitas) * 100) : 0; @endphp
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex justify-between items-center text-xs font-semibold mb-1.5">
                        <span class="text-slate-800">{{ $a->nama_area }}</span>
                        <span class="text-emerald-700">{{ $sisa }} / {{ $a->kapasitas }} Slot Tersedia</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2">
                        <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Aktivitas Terbaru</h3>
        <div class="space-y-2.5 text-xs">
            @foreach($logs as $l)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex justify-between gap-3">
                    <span class="text-slate-700">{{ $l->aktivitas }}</span>
                    <span class="text-slate-400 whitespace-nowrap">{{ $l->waktu_aktivitas->format('H:i') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
