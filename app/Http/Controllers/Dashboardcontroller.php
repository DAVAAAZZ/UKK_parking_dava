<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
    use App\Models\Kendaraan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil tanggal dari request, kalau kosong pakai awal & akhir bulan
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // Data utama
        $totalKendaraan = Kendaraan::count();
        $totalKapasitas = AreaParkir::sum('kapasitas');
        $totalTerisi = Transaksi::where('status', 'masuk')->count();
$kapasitasTersedia = $totalKapasitas - $totalTerisi;

        $kapasitasTersedia = $totalKapasitas - $totalTerisi;

        $totalTransaksi = Transaksi::whereBetween('waktu_masuk', [$start, $end])->count();
        $transaksiMasuk = Transaksi::whereBetween('waktu_keluar', [$start, $end])->where('status', 'keluar')->count();
        $transaksiKeluar = Transaksi::whereBetween('waktu_keluar', [$start, $end])->where('status', 'keluar')->count();
       $totalPendapatan = Transaksi::whereBetween('waktu_keluar', [$start, $end])
    ->where('status', 'keluar')
    ->whereNotNull('biaya_total')
    ->sum('biaya_total');


        $transaksiTerbaru = Transaksi::with(['kendaraan', 'area'])
            ->whereBetween('waktu_masuk', [$start, $end])
            ->orderBy('waktu_masuk', 'desc')
            ->limit(10)
            ->get();

        // Statistik Per Petugas & Per Area (opsional)
        $statistikPerPetugas = $user->role === 'admin'
    ? Transaksi::selectRaw('id_user, COUNT(*) as total_transaksi')
        ->groupBy('id_user')
        ->with('user')
        ->get()
    : collect();


     $statistikArea = AreaParkir::withCount([
    // Ini untuk menghitung total sejarah transaksi di area tersebut (buat info saja)
    'transaksi as total_transaksi' => function ($q) use ($start, $end) {
        $q->whereBetween('waktu_masuk', [$start, $end]);
    },
    // INI KUNCINYA: Tambahkan count khusus untuk yang MASIH PARKIR (Status Masuk)
    'transaksi as terisi' => function ($q) {
        $q->where('status', 'masuk');
    }
])->withSum([
    'transaksi as pendapatan_area' => function ($q) use ($start, $end) {
        $q->whereBetween('waktu_keluar', [$start, $end])
          ->where('status', 'keluar');
    }
], 'biaya_total')->get();


        return view('dashboard', compact(
    'user',
    'startDate',
    'endDate',
    'totalKendaraan',
    'totalKapasitas',
    'totalTerisi',          // <--- tambahkan ini
    'kapasitasTersedia',
    'totalTransaksi',
    'transaksiMasuk',
    'transaksiKeluar',
    'totalPendapatan',
    'transaksiTerbaru',
    'statistikPerPetugas',
    'statistikArea'
));
    }
}
