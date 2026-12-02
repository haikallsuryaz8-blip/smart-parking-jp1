@extends('layouts.app')
@section('title', 'Struk Parkir QR')
@section('content')
<div class="max-w-sm mx-auto bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
    <img src="{{ asset('images/logo-jp1.png') }}" alt="Logo JP1" class="w-12 h-12 object-contain mx-auto mb-2">
    <h3 class="text-sm font-extrabold text-slate-900 uppercase">Smart Parking — SMK Jakarta Pusat 1</h3>
    <p class="text-[11px] text-slate-500 mb-4">Jl. Abdul Muis No. 44, Gambir, Jakarta Pusat</p>

    <div class="border-y border-dashed border-slate-300 py-3 my-3 text-xs space-y-1.5 text-left">
        <div class="flex justify-between"><span class="text-slate-500">Kode Karcis</span><span class="font-mono font-bold">{{ $transaksi->kode_karcis }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Plat Nomor</span><span class="font-mono font-bold">{{ $transaksi->plat_nomor }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Jenis / Area</span><span>{{ $transaksi->jenis_kendaraan }} / {{ $transaksi->area->nama_area ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Waktu Masuk</span><span>{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</span></div>
        @if($transaksi->status === 'KELUAR')
            <div class="flex justify-between"><span class="text-slate-500">Waktu Keluar</span><span>{{ optional($transaksi->waktu_keluar)->format('d/m/Y H:i') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Durasi</span><span>{{ $transaksi->durasi_jam }} Jam</span></div>
            <div class="flex justify-between text-sm font-extrabold text-emerald-700 pt-1 border-t border-slate-200">
                <span>TOTAL BAYAR</span><span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
            </div>
        @else
            <div class="flex justify-between font-bold text-amber-600"><span>Status</span><span>SEDANG PARKIR</span></div>
        @endif
    </div>

    <div id="qrcode" class="flex justify-center my-4"></div>
    <p class="text-[10px] text-slate-400 mb-4">Simpan struk ini sebagai bukti parkir resmi.</p>

    <div class="no-print flex gap-2">
        <button onclick="window.print()" class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs">
            <i class="fa-solid fa-print mr-1"></i> Cetak Struk
        </button>
        <a href="{{ route('petugas.transaksi') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">Kembali</a>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: "{{ $transaksi->kode_karcis }}|{{ $transaksi->plat_nomor }}",
        width: 110,
        height: 110
    });
</script>
@endsection
