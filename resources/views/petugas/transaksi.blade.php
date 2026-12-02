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
                <input type="text" name="plat_nomor" required placeholder="B 1234 ABC"
                    pattern="^[A-Za-z]{1,2}\s?[0-9]{1,4}\s?[A-Za-z]{1,3}$"
                    title="Format resmi Indonesia: Kode Wilayah (1-2 huruf) + Angka (1-4 digit) + Huruf Seri (1-3 huruf). Contoh: B 1234 ABC"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-base font-mono font-bold uppercase text-center">
                <p class="text-[10px] text-slate-400 mt-1 text-center">Format resmi: Kode Wilayah + Angka + Huruf Seri (Contoh: B 1234 ABC)</p>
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

        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-slate-900">Kendaraan Sedang Parkir (Gate Out)</h3>
            <button type="button" onclick="toggleQrScanner()" id="btnScanCam" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold flex items-center gap-1.5">
                <i class="fa-solid fa-camera"></i><span>Nyalakan Kamera (Scan QR)</span>
            </button>
        </div>

        <div id="qrReaderWrap" class="hidden mb-4 p-4 rounded-xl bg-slate-50 border border-emerald-200">
            <div id="qr-reader" class="w-full max-w-xs mx-auto rounded-lg overflow-hidden"></div>
            <p id="qrStatus" class="text-center text-xs text-slate-500 mt-2">Arahkan kamera ke QR Code struk parkir...</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase">
                    <tr><th class="p-3">Karcis</th><th class="p-3">Plat Nomor</th><th class="p-3">Area</th><th class="p-3">Masuk</th><th class="p-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($parkirAktif as $p)
                    <tr data-karcis="{{ $p->kode_karcis }}" data-plat="{{ $p->plat_nomor }}">
                        <td class="p-3 font-mono text-[11px]">{{ $p->kode_karcis }}</td>
                        <td class="p-3 font-mono font-bold">{{ $p->plat_nomor }} <span class="text-slate-400 font-normal">({{ $p->jenis_kendaraan }})</span></td>
                        <td class="p-3">{{ $p->area->nama_area ?? '-' }}</td>
                        <td class="p-3">{{ $p->waktu_masuk->format('d/m H:i') }}</td>
                        <td class="p-3 flex items-center gap-2">
                            <form id="gateout-{{ $p->kode_karcis }}" action="{{ route('petugas.gate_out', $p) }}" method="POST">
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

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode = null;
    let scannerRunning = false;
    let qrSubmitting = false;

    function toggleQrScanner() {
        const wrap = document.getElementById('qrReaderWrap');
        const btn = document.getElementById('btnScanCam');
        if (scannerRunning) {
            html5QrCode.stop().then(() => {
                scannerRunning = false;
                wrap.classList.add('hidden');
                btn.innerHTML = '<i class="fa-solid fa-camera"></i><span>Nyalakan Kamera (Scan QR)</span>';
            });
            return;
        }
        wrap.classList.remove('hidden');
        btn.innerHTML = '<i class="fa-solid fa-stop"></i><span>Tutup Kamera</span>';
        html5QrCode = new Html5Qrcode("qr-reader");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            (decodedText) => {
                if (qrSubmitting) return;
                const kode = decodedText.split('|')[0].trim();
                const form = document.getElementById('gateout-' + kode);
                if (form) {
                    qrSubmitting = true;
                    document.getElementById('qrStatus').innerText = 'Karcis ditemukan: ' + kode + ' — memproses Gate Out...';
                    html5QrCode.stop().finally(() => form.submit());
                } else {
                    document.getElementById('qrStatus').innerText = 'Karcis ' + kode + ' tidak ditemukan di daftar parkir aktif.';
                }
            },
            () => {}
        ).then(() => {
            scannerRunning = true;
        }).catch(err => {
            document.getElementById('qrStatus').innerText = 'Kamera tidak dapat diakses: ' + err;
        });
    }
</script>
@endsection
