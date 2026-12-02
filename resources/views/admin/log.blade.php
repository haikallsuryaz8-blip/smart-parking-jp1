@extends('layouts.app')
@section('title', 'Akses Log Aktivitas')
@section('content')
<div class="bg-white p-5 rounded-2xl border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <h3 class="text-sm font-bold text-slate-900">Riwayat & Log Aktivitas Sistem</h3>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari aktivitas..." class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            <button class="px-4 py-1.5 bg-slate-900 text-white rounded-xl text-xs font-semibold">Cari</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr><th class="p-3 text-center">No</th><th class="p-3">Waktu</th><th class="p-3">User</th><th class="p-3">Aktivitas</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $l)
                <tr>
                    <td class="p-3 text-center font-mono font-bold text-slate-400 align-top">#{{ $l->id }}</td>
                    <td class="p-3 text-slate-500 whitespace-nowrap align-top">{{ $l->waktu_aktivitas->format('d/m/Y H:i:s') }}</td>
                    <td class="p-3 font-semibold align-top">{{ $l->user->nama_lengkap ?? 'System' }}</td>
                    <td class="p-3 align-top">
                        <div class="block w-full bg-slate-50 px-3 py-2 rounded-lg border border-slate-200 text-slate-700 break-words">{{ $l->aktivitas }}</div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
