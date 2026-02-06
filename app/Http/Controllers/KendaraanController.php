<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Kendaraan::paginate(10);
        return view('admin.kendaraan.index', [
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kendaraan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // 1. Validasi data
    $validated = $request->validate([
        'plat_nomor'      => 'required|string|unique:kendaraans,plat_nomor|max:15',
        'jenis_kendaraan' => 'required|in:mobil,motor,lainnya',
        'warna'           => 'required|string|max:50',
        'pemilik'         => 'required|string|max:255',
        'id_user'         => 'required|exists:users,id',
    ]);

    try {
        // 2. Simpan ke database
        // Pastikan nama model Anda 'Kendaraan'
        Kendaraan::create($validated);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('admin.kendaraan.index')
                         ->with('success', 'Kendaraan ' . $request->plat_nomor . ' berhasil didaftarkan.');

    } catch (\Exception $e) {
        // Jika gagal, kembali ke form dengan pesan error asli untuk debug
        return redirect()->back()
                         ->withInput()
                         ->with('error', 'Gagal mendaftarkan kendaraan: ' . $e->getMessage());
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Kendaraan::findOrFail($id);
        return view('admin.Kendaraan.update', [
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */ 
   public function update(Request $request, string $id)
{
    // Validasi
    $validated = $request->validate([
        // Gunakan required agar user TIDAK BISA mengosongkan nama
        'nama_kendaraan' => 'required|string|max:255', 
    ]);

    try {
        $data = Kendaraan::findOrFail($id);
        
        // Update Data
        $data->update([
            'nama_kendaraan' => $validated['nama_kendaraan']
        ]);

        return redirect()->route('admin.kendaraan.index')
                         ->with('success', 'Data Kendaraan berhasil diperbarui.');

    } catch(\Exception $e) {
        // Perbaiki route name (biasanya huruf kecil) & Tampilkan error asli
        return redirect()->back()
                         ->withInput()
                         ->with('error', 'Gagal update: ' . $e->getMessage());
    }
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Kendaraan::findOrFail($id);
        try{
            $data->delete();
            return redirect()->route('admin.kendaraan.index')->with('success', 'Area Parkir berhasil dihapus.');
            } catch(\Exception $e) {
            return redirect()->route('admin.kendaraan.index')->with('error', 'Area Parkir gagal dihapus.');

        }
    }
}