@extends('layouts.app')
@section('title', 'CRUD Tarif Parkir')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 h-fit">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Tarif Parkir</h3>
        <form action="{{ route('admin.tarif.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Jenis Kendaraan</label>
                <input type="text" name="jenis_kendaraan" required placeholder="Motor / Mobil / Truk" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Tarif Per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" required min="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Keterangan</label>
                <input type="text" name="keterangan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan Tarif</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 overflow-x-auto">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Daftar Tarif Parkir</h3>
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3">Jenis Kendaraan</th><th class="p-3">Tarif / Jam</th><th class="p-3">Keterangan</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tarifs as $t)
                <tr>
                    <td class="p-3 font-semibold">{{ $t->jenis_kendaraan }}</td>
                    <td class="p-3 font-bold text-emerald-700">Rp {{ number_format($t->tarif_per_jam, 0, ',', '.') }}</td>
                    <td class="p-3 text-slate-500">{{ $t->keterangan ?? '-' }}</td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <button type="button"
                                onclick='openEditTarif(@json([
                                    "id" => $t->id,
                                    "jenis_kendaraan" => $t->jenis_kendaraan,
                                    "tarif_per_jam" => $t->tarif_per_jam,
                                    "keterangan" => $t->keterangan ?? ""
                                ]))'
                                class="text-indigo-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('admin.tarif.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tarif ini?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 hover:underline font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Tarif -->
<div id="modalEditTarif" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-200 shadow-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-900">Edit Tarif Parkir</h3>
            <button type="button" onclick="closeEditTarif()" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
        </div>
        <form id="formEditTarif" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Jenis Kendaraan</label>
                <input type="text" id="edit_jenis_kendaraan_tarif" name="jenis_kendaraan" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Tarif Per Jam (Rp)</label>
                <input type="number" id="edit_tarif_per_jam" name="tarif_per_jam" required min="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Keterangan</label>
                <input type="text" id="edit_keterangan_tarif" name="keterangan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditTarif()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditTarif(data) {
        document.getElementById('formEditTarif').action = "{{ url('/admin/tarif') }}/" + data.id;
        document.getElementById('edit_jenis_kendaraan_tarif').value = data.jenis_kendaraan || '';
        document.getElementById('edit_tarif_per_jam').value = data.tarif_per_jam ?? 0;
        document.getElementById('edit_keterangan_tarif').value = data.keterangan || '';
        document.getElementById('modalEditTarif').classList.remove('hidden');
    }
    function closeEditTarif() {
        document.getElementById('modalEditTarif').classList.add('hidden');
    }
</script>
@endsection
