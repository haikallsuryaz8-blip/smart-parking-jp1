<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Smart Parking SMK Jakarta Pusat 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 p-7 sm:p-9">
            <div class="text-center mb-6">
                <img src="{{ asset('images/logo-jp1.png') }}" alt="Logo SMK Jakarta Pusat 1" class="w-16 h-16 object-contain mx-auto mb-3 drop-shadow-sm">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Smart Parking</h1>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider mt-1">SMK JAKARTA PUSAT 1</p>
                <div class="inline-flex items-center gap-1.5 mt-2.5 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-medium text-slate-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>QR Ticket &bull; Slot Monitor &bull; Member</span>
                </div>
            </div>

            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs flex items-center gap-2">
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
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-lock text-xs"></i></span>
                        <input type="password" name="password" id="password" required placeholder="Masukkan password"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-lg shadow-emerald-600/25 transition flex items-center justify-center gap-2">
                    <span>Masuk ke Aplikasi</span><i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200">
                <div class="flex items-center justify-between text-[11px] mb-2.5">
                    <span class="font-bold text-slate-500 uppercase">Pilih Akun (1-Klik Masuk):</span>
                    <span class="text-emerald-600 font-semibold">Klik untuk login</span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <button type="button" onclick="quickLogin('admin','admin123')" class="p-2.5 bg-slate-50 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-400 rounded-xl text-center transition">
                        <strong class="text-emerald-700 block">Admin</strong>
                        <span class="text-[10px] text-slate-500 font-mono">admin</span>
                    </button>
                    <button type="button" onclick="quickLogin('petugas','petugas123')" class="p-2.5 bg-slate-50 hover:bg-teal-50 border border-slate-200 hover:border-teal-400 rounded-xl text-center transition">
                        <strong class="text-teal-700 block">Petugas</strong>
                        <span class="text-[10px] text-slate-500 font-mono">petugas</span>
                    </button>
                    <button type="button" onclick="quickLogin('owner','owner123')" class="p-2.5 bg-slate-50 hover:bg-purple-50 border border-slate-200 hover:border-purple-400 rounded-xl text-center transition">
                        <strong class="text-purple-700 block">Owner</strong>
                        <span class="text-[10px] text-slate-500 font-mono">owner</span>
                    </button>
                </div>
            </div>
        </div>
        <p class="text-center text-[11px] text-slate-400 mt-5">&copy; 2026 Smart Parking &bull; SMK JAKARTA PUSAT 1</p>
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
