<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\TarifParkir;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\TransaksiParkir;
use App\Models\LogAktivitas;

class AdminController extends Controller
{
    private function log(string $msg): void
    {
        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => $msg,
            'waktu_aktivitas' => now(),
        ]);
    }

    public function dashboard()
    {
        $totalUser = User::count();
        $totalArea = AreaParkir::count();
        $totalKendaraan = Kendaraan::count();
        $parkirAktif = TransaksiParkir::where('status', 'MASUK')->count();
        $pendapatanHariIni = TransaksiParkir::where('status', 'KELUAR')->whereDate('waktu_keluar', today())->sum('total_bayar');
        $areas = AreaParkir::all();
        $logs = LogAktivitas::with('user')->orderByDesc('id')->limit(8)->get();

        return view('admin.dashboard', compact('totalUser', 'totalArea', 'totalKendaraan', 'parkirAktif', 'pendapatanHariIni', 'areas', 'logs'));
    }

    // CRUD User
    public function users()
    {
        $users = User::orderByDesc('id')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|unique:users,username',
            'nama_lengkap' => 'required|string',
            'password' => 'required|string|min:4',
            'role' => 'required|in:admin,petugas,owner',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['status_aktif'] = true;
        User::create($data);
        $this->log("Menambahkan user baru: {$data['username']} ({$data['role']})");
        return back()->with('success', 'User berhasil ditambahkan!');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string',
            'role' => 'required|in:admin,petugas,owner',
            'status_aktif' => 'required|boolean',
        ]);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        $this->log("Memperbarui data user: {$user->username}");
        return back()->with('success', 'User berhasil diperbarui!');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri!');
        }
        $uname = $user->username;
        $user->delete();
        $this->log("Menghapus user: {$uname}");
        return back()->with('success', 'User berhasil dihapus!');
    }

    // CRUD Tarif Parkir
    public function tarif()
    {
        $tarifs = TarifParkir::orderBy('id')->get();
        return view('admin.tarif', compact('tarifs'));
    }

    public function storeTarif(Request $request)
    {
        $data = $request->validate([
            'jenis_kendaraan' => 'required|string',
            'tarif_per_jam' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);
        TarifParkir::create($data);
        $this->log("Menambahkan tarif parkir: {$data['jenis_kendaraan']} (Rp {$data['tarif_per_jam']}/jam)");
        return back()->with('success', 'Tarif parkir berhasil ditambahkan!');
    }

    public function updateTarif(Request $request, TarifParkir $tarif)
    {
        $data = $request->validate([
            'jenis_kendaraan' => 'required|string',
            'tarif_per_jam' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);
        $tarif->update($data);
        $this->log("Memperbarui tarif parkir: {$tarif->jenis_kendaraan} (Rp {$data['tarif_per_jam']}/jam)");
        return back()->with('success', 'Tarif parkir berhasil diperbarui!');
    }

    public function destroyTarif(TarifParkir $tarif)
    {
        $nama = $tarif->jenis_kendaraan;
        $tarif->delete();
        $this->log("Menghapus tarif parkir: {$nama}");
        return back()->with('success', 'Tarif parkir berhasil dihapus!');
    }

    // CRUD Area Parkir
    public function area()
    {
        $areas = AreaParkir::orderBy('id')->get();
        return view('admin.area', compact('areas'));
    }

    public function storeArea(Request $request)
    {
        $data = $request->validate([
            'nama_area' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
        ]);
        $data['terisi'] = 0;
        AreaParkir::create($data);
        $this->log("Menambahkan area parkir: {$data['nama_area']} (kapasitas {$data['kapasitas']})");
        return back()->with('success', 'Area parkir berhasil ditambahkan!');
    }

    public function updateArea(Request $request, AreaParkir $area)
    {
        $data = $request->validate([
            'nama_area' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
        ]);
        $area->update($data);
        $this->log("Memperbarui area parkir: {$area->nama_area}");
        return back()->with('success', 'Area parkir berhasil diperbarui!');
    }

    public function destroyArea(AreaParkir $area)
    {
        $nama = $area->nama_area;
        $area->delete();
        $this->log("Menghapus area parkir: {$nama}");
        return back()->with('success', 'Area parkir berhasil dihapus!');
    }

    // CRUD Kendaraan & Member
    public function kendaraan()
    {
        $kendaraans = Kendaraan::orderByDesc('id')->get();
        return view('admin.kendaraan', compact('kendaraans'));
    }

    public function storeKendaraan(Request $request)
    {
        $data = $request->validate([
            'plat_nomor' => 'required|string|unique:kendaraan,plat_nomor',
            'jenis_kendaraan' => 'required|string',
            'pemilik' => 'nullable|string',
            'is_member' => 'nullable|boolean',
            'masa_berlaku_member' => 'nullable|date',
        ]);
        $data['plat_nomor'] = strtoupper(trim($data['plat_nomor']));
        $data['is_member'] = $request->boolean('is_member');
        Kendaraan::create($data);
        $this->log("Menambahkan data kendaraan: {$data['plat_nomor']}");
        return back()->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function updateKendaraan(Request $request, Kendaraan $kendaraan)
    {
        $data = $request->validate([
            'plat_nomor' => 'required|string|unique:kendaraan,plat_nomor,' . $kendaraan->id,
            'jenis_kendaraan' => 'required|string',
            'pemilik' => 'nullable|string',
            'is_member' => 'nullable|boolean',
            'masa_berlaku_member' => 'nullable|date',
        ]);
        $data['plat_nomor'] = strtoupper(trim($data['plat_nomor']));
        $data['is_member'] = $request->boolean('is_member');
        $kendaraan->update($data);
        $this->log("Memperbarui data kendaraan: {$kendaraan->plat_nomor}");
        return back()->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroyKendaraan(Kendaraan $kendaraan)
    {
        $plat = $kendaraan->plat_nomor;
        $kendaraan->delete();
        $this->log("Menghapus data kendaraan: {$plat}");
        return back()->with('success', 'Data kendaraan berhasil dihapus!');
    }

    // Akses Log Aktivitas
    public function logAktivitas(Request $request)
    {
        $q = $request->get('q');
        $logs = LogAktivitas::with('user')
            ->when($q, fn($query) => $query->where('aktivitas', 'like', "%{$q}%"))
            ->orderByDesc('id')
            ->limit(200)
            ->get();
        return view('admin.log', compact('logs', 'q'));
    }
}
