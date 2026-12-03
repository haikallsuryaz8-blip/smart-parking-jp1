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
                        <div class="flex items-center gap-3">
                            <button type="button"
                                onclick='openEditKendaraan(@json([
                                    "id" => $k->id,
                                    "plat_nomor" => $k->plat_nomor,
                                    "jenis_kendaraan" => $k->jenis_kendaraan,
                                    "pemilik" => $k->pemilik ?? "",
                                    "is_member" => (bool) $k->is_member,
                                    "masa_berlaku_member" => $k->masa_berlaku_member ? $k->masa_berlaku_member->format("Y-m-d") : ""
                                ]))'
                                class="text-indigo-600 hover:underline font-semibold">Edit</button>
                            <form action="{{ route('admin.kendaraan.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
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

<!-- Modal Edit Kendaraan -->
<div id="modalEditKendaraan" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-200 shadow-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-900">Edit Data Kendaraan</h3>
            <button type="button" onclick="closeEditKendaraan()" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
        </div>
        <form id="formEditKendaraan" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Plat Nomor</label>
                <input type="text" id="edit_plat_nomor" name="plat_nomor" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl uppercase">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Jenis Kendaraan</label>
                <select id="edit_jenis_kendaraan" name="jenis_kendaraan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="Motor">Motor</option>
                    <option value="Mobil">Mobil</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Pemilik</label>
                <input type="text" id="edit_pemilik" name="pemilik" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <label class="flex items-center gap-2 font-semibold text-slate-700">
                <input type="checkbox" id="edit_is_member" name="is_member" value="1" class="rounded"> Member Bulanan (Gratis Parkir)
            </label>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Masa Berlaku Member</label>
                <input type="date" id="edit_masa_berlaku_member" name="masa_berlaku_member" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditKendaraan()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditKendaraan(data) {
        const form = document.getElementById('formEditKendaraan');
        form.action = "{{ url('/admin/kendaraan') }}/" + data.id;
        document.getElementById('edit_plat_nomor').value = data.plat_nomor || '';
        document.getElementById('edit_jenis_kendaraan').value = data.jenis_kendaraan || 'Motor';
        document.getElementById('edit_pemilik').value = data.pemilik || '';
        document.getElementById('edit_is_member').checked = !!data.is_member;
        document.getElementById('edit_masa_berlaku_member').value = data.masa_berlaku_member || '';
        document.getElementById('modalEditKendaraan').classList.remove('hidden');
    }

    function closeEditKendaraan() {
        document.getElementById('modalEditKendaraan').classList.add('hidden');
    }
</script>
@endsection
