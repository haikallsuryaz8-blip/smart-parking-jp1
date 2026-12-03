<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Parking') — SMK JAKARTA PUSAT 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-indigo-50/40 text-slate-800 min-h-screen flex">
    <aside class="no-print w-64 bg-white text-slate-700 flex-shrink-0 hidden md:flex flex-col justify-between border-r border-indigo-100 shadow-sm">
        <div>
            <div class="p-5 border-b border-indigo-100 flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
                <img src="{{ asset('images/logo-jp1.png') }}" alt="Logo JP1" class="w-10 h-10 object-contain bg-white rounded-xl p-1 shadow-sm">
                <div>
                    <h1 class="text-sm font-extrabold tracking-tight">Smart Parking</h1>
                    <p class="text-[10px] text-indigo-100 font-semibold uppercase tracking-wider">SMK JAKARTA PUSAT 1</p>
                </div>
            </div>

            <div class="p-3.5 mx-3 my-3.5 rounded-2xl bg-indigo-50/70 border border-indigo-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold uppercase shadow-sm">
                    {{ substr(auth()->user()->username, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->nama_lengkap }}</p>
                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-indigo-100 text-indigo-700">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </div>
            </div>

            <nav class="px-3 space-y-1 text-xs font-medium">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-gauge-high w-4 text-center"></i><span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-users w-4 text-center"></i><span>CRUD User</span>
                    </a>
                    <a href="{{ route('admin.tarif') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.tarif*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-tags w-4 text-center"></i><span>CRUD Tarif Parkir</span>
                    </a>
                    <a href="{{ route('admin.area') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.area*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-map-location-dot w-4 text-center"></i><span>CRUD Area Parkir</span>
                    </a>
                    <a href="{{ route('admin.kendaraan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.kendaraan*') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-car w-4 text-center"></i><span>CRUD Kendaraan</span>
                    </a>
                    <a href="{{ route('admin.log') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.log') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-clock-rotate-left w-4 text-center"></i><span>Log Aktivitas</span>
                    </a>
                @elseif(auth()->user()->role === 'petugas')
                    <div class="px-3 pt-2 pb-1 text-[10px] font-bold text-indigo-400 uppercase tracking-wider">Navigasi Utama</div>
                    <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('petugas.dashboard') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-gauge-high w-4 text-center"></i><span>Dashboard Kasir</span>
                    </a>
                    <a href="{{ route('petugas.transaksi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('petugas.transaksi') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-cash-register w-4 text-center"></i><span>Transaksi Masuk & Keluar</span>
                    </a>
                    <a href="{{ route('petugas.slot') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('petugas.slot') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-square-parking w-4 text-center"></i><span>Status Slot Parkir</span>
                    </a>
                @elseif(auth()->user()->role === 'owner')
                    <a href="{{ route('owner.rekap') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('owner.rekap') ? 'bg-indigo-600 text-white font-semibold shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <i class="fa-solid fa-chart-line w-4 text-center"></i><span>Rekap Transaksi</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-indigo-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-semibold transition">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="no-print bg-white/90 backdrop-blur border-b border-indigo-100 px-6 py-4 flex items-center justify-between sticky top-0 z-30">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">@yield('title', 'Dashboard')</h2>
                <p class="text-xs text-indigo-500 font-medium">Smart Parking System • SMK Jakarta Pusat 1</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold hidden sm:inline">{{ now()->format('d M Y') }}</span>
                <form action="{{ route('logout') }}" method="POST" class="md:hidden">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-semibold">Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
