<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Smart Parking SMK Jakarta Pusat 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-indigo-50/50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl shadow-indigo-900/10 border border-indigo-100 overflow-hidden grid grid-cols-1 md:grid-cols-2">
        <!-- Left Hero Panel -->
        <div class="bg-gradient-to-br from-indigo-600 via-blue-600 to-violet-700 p-8 sm:p-10 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-3 bg-white/15 backdrop-blur-md px-3.5 py-2 rounded-2xl border border-white/20 mb-8">
                    <img src="{{ asset('images/logo-jp1.png') }}" alt="Logo SMK Jakarta Pusat 1" class="w-9 h-9 object-contain bg-white rounded-xl p-1">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider block">SMK Jakarta Pusat 1</span>
                        <span class="text-[10px] text-indigo-100">Smart Parking System v2</span>
                    </div>
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight leading-tight mb-3">Kelola Parkir Lebih Cepat &amp; Modern</h1>
                <p class="text-sm text-indigo-100 leading-relaxed">Sistem monitoring slot parkir real-time, transaksi masuk-keluar, dan laporan rekapitulasi terintegrasi.</p>
            </div>

            <div class="relative z-10 mt-8 space-y-2.5 text-xs text-indigo-50">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center"><i class="fa-solid fa-qrcode"></i></span>
                    <span>Tiket QR &amp; Struk Cetak Otomatis</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center"><i class="fa-solid fa-square-parking"></i></span>
                    <span>Monitoring Slot Area Real-Time</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-white/15 flex items-center justify-center"><i class="fa-solid fa-chart-pie"></i></span>
                    <span>Rekap Pendapatan &amp; Log Aktivitas</span>
                </div>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-2xl font-extrabold text-slate-900">Selamat Datang</h2>
                <p class="text-xs text-slate-500 mt-1">Silakan masuk menggunakan akun petugas, admin, atau owner.</p>
            </div>

            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span>
                </div>
            @endif

            <form id="loginForm" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-user text-xs"></i></span>
                        <input type="text" name="username" id="username" required placeholder="Masukkan username"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-lock text-xs"></i></span>
                        <input type="password" name="password" id="password" required placeholder="Masukkan password"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-lg shadow-indigo-600/25 transition flex items-center justify-center gap-2">
                    <span>Masuk ke Aplikasi</span><i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="flex items-center justify-between text-[11px] mb-2.5">
                    <span class="font-bold text-slate-500 uppercase">Akses Cepat (1-Klik):</span>
                    <span class="text-indigo-600 font-semibold">Pilih Role</span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <button type="button" onclick="quickLogin('admin','admin123')" class="p-2.5 bg-indigo-50/60 hover:bg-indigo-100 border border-indigo-200 rounded-xl text-center transition">
                        <strong class="text-indigo-700 block">Admin</strong>
                        <span class="text-[10px] text-slate-500 font-mono">admin</span>
                    </button>
                    <button type="button" onclick="quickLogin('petugas','petugas123')" class="p-2.5 bg-blue-50/60 hover:bg-blue-100 border border-blue-200 rounded-xl text-center transition">
                        <strong class="text-blue-700 block">Petugas</strong>
                        <span class="text-[10px] text-slate-500 font-mono">petugas</span>
                    </button>
                    <button type="button" onclick="quickLogin('owner','owner123')" class="p-2.5 bg-violet-50/60 hover:bg-violet-100 border border-violet-200 rounded-xl text-center transition">
                        <strong class="text-violet-700 block">Owner</strong>
                        <span class="text-[10px] text-slate-500 font-mono">owner</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function quickLogin(u, p) {
            document.getElementById('username').value = u;
            document.getElementById('password').value = p;
            document.getElementById('loginForm').submit();
        }
    </script>
</body>
</html>