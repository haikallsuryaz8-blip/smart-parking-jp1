@extends('layouts.app')
@section('title', 'Transaksi Parkir (Gate In & Gate Out)')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-car-side text-emerald-600"></i><span>Gate In (Kendaraan Masuk)</span>
        </h3>
        <form action="{{ route('petugas.gate_in') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nomor Polisi (Plat Nomor)</label>
                <input type="text" name="plat_nomor" required placeholder="B 1234 ABC" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-base font-mono font-bold uppercase text-center">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Kategori / Tarif</label>
                <select name="id_tarif" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    @foreach($tarifs as $t)
                        <option value="{{ $t->id }}">{{ $t->jenis_kendaraan }} — Rp {{ number_format($t->tarif_per_jam, 0, ',', '.') }}/jam</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Pilih Area Parkir</label>
                <select name="id_area" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    @foreach($areas as $a)
                        <option value="{{ $a->id }}">{{ $a->nama_area }} (Sisa {{ max(0, $a->kapasitas - $a->terisi) }} slot)</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20">
                <i class="fa-solid fa-qrcode mr-1"></i> Terbitkan Karcis QR & Buka Palang
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Peta Ketersediaan Slot Area Parkir</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
            @foreach($areas as $a)
                @php $sisa = max(0, $a->kapasitas - $a->terisi); @endphp
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-bold text-slate-800">{{ $a->nama_area }}</p>
                    <p class="text-xl font-extrabold text-emerald-600 mt-1">{{ $sisa }} <span class="text-xs font-normal text-slate-500">/ {{ $a->kapasitas }} Slot</span></p>
                </div>
            @endforeach
        </div>

        <h3 class="text-sm font-bold text-slate-900 mb-3">Kendaraan Sedang Parkir (Gate Out)</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase">
                    <tr><th class="p-3">Karcis</th><th class="p-3">Plat Nomor</th><th class="p-3">Area</th><th class="p-3">Masuk</th><th class="p-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($parkirAktif as $p)
                    <tr>
                        <td class="p-3 font-mono text-[11px]">{{ $p->kode_karcis }}</td>
                        <td class="p-3 font-mono font-bold">{{ $p->plat_nomor }} <span class="text-slate-400 font-normal">({{ $p->jenis_kendaraan }})</span></td>
                        <td class="p-3">{{ $p->area->nama_area ?? '-' }}</td>
                        <td class="p-3">{{ $p->waktu_masuk->format('d/m H:i') }}</td>
                        <td class="p-3 flex items-center gap-2">
                            <form action="{{ route('petugas.gate_out', $p) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-semibold">Gate Out</button>
                            </form>
                            <a href="{{ route('petugas.struk', $p) }}" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold">Struk</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-4 text-center text-slate-400">Tidak ada kendaraan sedang parkir.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="bg-white p-5 rounded-2xl border border-slate-200">
    <h3 class="text-sm font-bold text-slate-900 mb-3">Riwayat Transaksi Selesai Hari Ini</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3">Karcis</th><th class="p-3">Plat</th><th class="p-3">Durasi</th><th class="p-3">Total Bayar</th><th class="p-3">Struk</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($riwayatHariIni as $r)
                <tr>
                    <td class="p-3 font-mono">{{ $r->kode_karcis }}</td>
                    <td class="p-3 font-mono font-bold">{{ $r->plat_nomor }}</td>
                    <td class="p-3">{{ $r->durasi_jam }} Jam</td>
                    <td class="p-3 font-bold text-emerald-700">Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                    <td class="p-3"><a href="{{ route('petugas.struk', $r) }}" class="text-emerald-600 hover:underline font-semibold">Cetak Struk</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-slate-400">Belum ada transaksi selesai hari ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
