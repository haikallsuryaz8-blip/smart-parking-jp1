@extends('layouts.app')
@section('title', 'CRUD Kendaraan & Member')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 h-fit">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Kendaraan</h3>
        <form action="{{ route('admin.kendaraan.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Plat Nomor</label>
                <input type="text" name="plat_nomor" required placeholder="B 1234 ABC" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl uppercase">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Jenis Kendaraan</label>
                <select name="jenis_kendaraan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="Motor">Motor</option>
                    <option value="Mobil">Mobil</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Pemilik</label>
                <input type="text" name="pemilik" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <label class="flex items-center gap-2 font-semibold text-slate-700">
                <input type="checkbox" name="is_member" value="1" class="rounded"> Member Bulanan (Gratis Parkir)
            </label>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Masa Berlaku Member</label>
                <input type="date" name="masa_berlaku_member" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan Kendaraan</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 overflow-x-auto">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Daftar Kendaraan</h3>
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3">Plat Nomor</th><th class="p-3">Jenis</th><th class="p-3">Pemilik</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($kendaraans as $k)
                <tr>
                    <td class="p-3 font-mono font-bold">{{ $k->plat_nomor }}</td>
                    <td class="p-3">{{ $k->jenis_kendaraan }}</td>
                    <td class="p-3">{{ $k->pemilik ?? '-' }}</td>
                    <td class="p-3">
                        @if($k->is_member)
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">MEMBER s/d {{ optional($k->masa_berlaku_member)->format('d/m/Y') }}</span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px]">REGULER</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <form action="{{ route('admin.kendaraan.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
