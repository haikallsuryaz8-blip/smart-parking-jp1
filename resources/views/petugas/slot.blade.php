@extends('layouts.app')
@section('title', 'Status Slot Parkir')
@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    @foreach($areas as $a)
        @php $sisa = max(0, $a->kapasitas - $a->terisi); $pct = $a->kapasitas > 0 ? round(($a->terisi / $a->kapasitas) * 100) : 0; @endphp
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">{{ $a->nama_area }}</h3>
            <p class="text-2xl font-extrabold text-emerald-600 mt-2">{{ $sisa }} <span class="text-xs font-normal text-slate-500">/ {{ $a->kapasitas }} Slot Tersedia</span></p>
            <div class="w-full bg-slate-200 rounded-full h-2 mt-3">
                <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
            </div>
        </div>
    @endforeach
</div>

<div class="bg-white p-5 rounded-2xl border border-slate-200">
    <h3 class="text-sm font-bold text-slate-900 mb-3">Kendaraan yang Sedang Terparkir</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3">Karcis</th><th class="p-3">Plat Nomor</th><th class="p-3">Jenis</th><th class="p-3">Area</th><th class="p-3">Waktu Masuk</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($parkirAktif as $p)
                <tr>
                    <td class="p-3 font-mono">{{ $p->kode_karcis }}</td>
                    <td class="p-3 font-mono font-bold">{{ $p->plat_nomor }}</td>
                    <td class="p-3">{{ $p->jenis_kendaraan }}</td>
                    <td class="p-3">{{ $p->area->nama_area ?? '-' }}</td>
                    <td class="p-3">{{ $p->waktu_masuk->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-slate-400">Semua slot kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
