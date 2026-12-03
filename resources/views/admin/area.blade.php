@extends('layouts.app')
@section('title', 'CRUD Area Parkir')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 h-fit">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah Area Parkir</h3>
        <form action="{{ route('admin.area.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nama Area</label>
                <input type="text" name="nama_area" required placeholder="Zona D - Basement" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Kapasitas Slot</label>
                <input type="number" name="kapasitas" required min="1" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan Area</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 overflow-x-auto">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Daftar Area Parkir</h3>
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3">Nama Area</th><th class="p-3">Kapasitas</th><th class="p-3">Terisi</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($areas as $a)
                <tr>
                    <td class="p-3 font-semibold">{{ $a->nama_area }}</td>
                    <td class="p-3">{{ $a->kapasitas }} Slot</td>
                    <td class="p-3 font-bold text-emerald-700">{{ $a->terisi }} Slot</td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <button type="button"
                                onclick='openEditArea(@json([
                                    "id" => $a->id,
                                    "nama_area" => $a->nama_area,
                                    "kapasitas" => $a->kapasitas
                                ]))'
                                class="text-indigo-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('admin.area.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus area ini?')">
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

<!-- Modal Edit Area -->
<div id="modalEditArea" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-200 shadow-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-900">Edit Area Parkir</h3>
            <button type="button" onclick="closeEditArea()" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
        </div>
        <form id="formEditArea" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nama Area</label>
                <input type="text" id="edit_nama_area" name="nama_area" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Kapasitas Slot</label>
                <input type="number" id="edit_kapasitas" name="kapasitas" required min="1" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditArea()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditArea(data) {
        document.getElementById('formEditArea').action = "{{ url('/admin/area') }}/" + data.id;
        document.getElementById('edit_nama_area').value = data.nama_area || '';
        document.getElementById('edit_kapasitas').value = data.kapasitas ?? 1;
        document.getElementById('modalEditArea').classList.remove('hidden');
    }
    function closeEditArea() {
        document.getElementById('modalEditArea').classList.add('hidden');
    }
</script>
@endsection
