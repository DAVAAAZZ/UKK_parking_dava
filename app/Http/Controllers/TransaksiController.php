<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi
     */
    public function index(Request $request)
    {
        $area = $request->query('area', null);
        $data = Transaksi::with(['kendaraan', 'area', 'user', 'tarif']);
        
        if($area) {
            $data = $data->where('id_area', $area);
        }
        
        $data = $data->paginate(10);

        return view('petugas.transaksi.index', [
            'transaksis' => $data
        ]);
    }

    /**
     * Form input kendaraan masuk
     */
    public function create()
    {
        return view('petugas.transaksi.create', [
            'kendaraans' => Kendaraan::all(),
            'tarifs' => Tarif::all(),
            'areas' => AreaParkir::whereColumn('terisi', '<', 'kapasitas')->get()
        ]);
    }

    /**
     * Proses Simpan Kendaraan Masuk
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kendaraan' => 'required|exists:kendaraans,id',
            'id_tarif'     => 'required|exists:tarifs,id',
            'id_area'      => 'required|exists:area_parkirs,id',
        ]);

        try {
            DB::beginTransaction();

            $area = AreaParkir::findOrFail($validated['id_area']);
            $kendaraan = Kendaraan::findOrFail($validated['id_kendaraan']);

            if ($area->terisi >= $area->kapasitas) {
                return back()->with('error', 'Area parkir penuh!');
            }

            $masihParkir = Transaksi::where('id_kendaraan', $validated['id_kendaraan'])
                ->where('status', 'masuk')
                ->exists();

            if ($masihParkir) {
                return back()->with('error', 'Kendaraan masih parkir!');
            }

            Transaksi::create([
                'id_kendaraan' => $validated['id_kendaraan'],
                'id_tarif'     => $validated['id_tarif'],
                'id_area'      => $validated['id_area'],
                'id_user'      => Auth::user()->id,
                'waktu_masuk'  => now(),
                'status'       => 'masuk',
            ]);

            $area->increment('terisi');

            LogAktivitas::create([
                'id_user'         => Auth::user()->id,
                'aktivitas'       => 'Masuk: ' . $kendaraan->plat_nomor,
                'waktu_aktivitas' => now(),
            ]);

            DB::commit();
            return redirect()->route('petugas.transaksi.index')->with('success', 'Berhasil masuk!');

        } catch(\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Proses Checkout (Update Data) - INI YANG TADI SALAH
     */
   public function update(Request $request, $id)
{
    // Load relasi biar pasti ada datanya
    $transaksi = Transaksi::with(['tarif', 'kendaraan', 'area'])->findOrFail($id);

    // Jangan proses kalau sudah keluar
    if ($transaksi->status == 'keluar') {
        return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi sudah selesai.');
    }

    $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
    $waktuKeluar = now();

    // Hitung durasi jam
    $durasi = $waktuMasuk->diffInHours($waktuKeluar);
    if ($durasi < 1) { $durasi = 1; }

    // Ambil tarif_perjam (Pastikan relasi tarif ada)
    $tarifPerJam = $transaksi->tarif ? $transaksi->tarif->tarif_perjam : 0;
    $totalBiaya = $durasi * $tarifPerJam;

    // Update Database
    $transaksi->update([
        'waktu_keluar' => $waktuKeluar,
        'durasi_jam'   => $durasi,
        'biaya_total'  => $totalBiaya,
        'status'       => 'keluar' 
    ]);

    // Kurangi isi parkiran
    if ($transaksi->area) {
        $transaksi->area->decrement('terisi');
    }

    return redirect()->route('petugas.transaksi.index')
        ->with('success', 'Checkout Berhasil! Plat: ' . $transaksi->kendaraan->plat_nomor . ' | Total: Rp ' . number_format($totalBiaya, 0, ',', '.'));
}
    /**
     * Form Edit (Jika diperlukan)
     */
    public function edit(string $id)
    {
        $data = Transaksi::findOrFail($id);
        return view('petugas.transaksi.update', [
            'data'      => $data,
            'kendaraan' => Kendaraan::all(),
            'tarif'     => Tarif::all(), // Mengambil semua kolom termasuk tarif_perjam
            'area'      => AreaParkir::all(),
            'user'      => User::all()
        ]);
    }

    /**
     * Hapus Transaksi
     */
    public function destroy(string $id)
    {
        $data = Transaksi::findOrFail($id);
        $data->delete();
        return redirect()->route('petugas.transaksi.index')->with('success', 'Dihapus.');
    }

    /**
     * Cetak Struk ke PDF
     */
    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif'])->findOrFail($id);
        $pdf = Pdf::loadView('petugas.transaksi.struk', compact('transaksi'))->setPaper([0, 0, 226, 350]);
        return $pdf->stream('struk_parkir'. $transaksi->id . '.pdf');
    }
}