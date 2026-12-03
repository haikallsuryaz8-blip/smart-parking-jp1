@extends('layouts.app')
@section('title', 'CRUD User')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 h-fit">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Tambah User Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Username</label>
                <input type="text" name="username" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Role</label>
                <select name="role" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan User</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 overflow-x-auto">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Daftar User</h3>
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3">Username</th><th class="p-3">Nama</th><th class="p-3">Role</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                <tr>
                    <td class="p-3 font-mono font-semibold">{{ $u->username }}</td>
                    <td class="p-3">{{ $u->nama_lengkap }}</td>
                    <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold uppercase text-[10px]">{{ $u->role }}</span></td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <button type="button"
                                onclick='openEditUser(@json([
                                    "id" => $u->id,
                                    "username" => $u->username,
                                    "nama_lengkap" => $u->nama_lengkap,
                                    "role" => $u->role
                                ]))'
                                class="text-indigo-600 hover:underline font-semibold">Edit</button>
                            @if($u->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 hover:underline font-semibold">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit User -->
<div id="modalEditUser" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-200 shadow-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-900">Edit Data User</h3>
            <button type="button" onclick="closeEditUser()" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
        </div>
        <form id="formEditUser" method="POST" class="space-y-3 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Username</label>
                <input type="text" id="edit_username" readonly class="w-full px-3 py-2 bg-slate-100 text-slate-500 border border-slate-200 rounded-xl cursor-not-allowed">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" id="edit_nama_lengkap" name="nama_lengkap" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Password Baru <span class="font-normal text-slate-400">(opsional)</span></label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Role</label>
                <select id="edit_role" name="role" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditUser()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditUser(data) {
        document.getElementById('formEditUser').action = "{{ url('/admin/users') }}/" + data.id;
        document.getElementById('edit_username').value = data.username || '';
        document.getElementById('edit_nama_lengkap').value = data.nama_lengkap || '';
        document.getElementById('edit_role').value = data.role || 'petugas';
        document.getElementById('modalEditUser').classList.remove('hidden');
    }
    function closeEditUser() {
        document.getElementById('modalEditUser').classList.add('hidden');
    }
</script>
@endsection
