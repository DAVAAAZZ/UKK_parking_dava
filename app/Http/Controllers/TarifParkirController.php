<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifParkirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Tarif::paginate(10);
        return view('admin.tarif_parkir.index', [
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tarif_parkir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:mobil,motor,lainnya',
            'tarif_perjam' => 'required|numeric|min:0'
        ]);

        try{
            $validated['terisi'] = 0;
            $data = Tarif::create($validated);
            return redirect()->route('admin.tarif-parkir.index')->with('success', 'Tarif Parkir berhasil ditambahkan.');
            } catch(\Exception $e) {
            return redirect()->route('admin.tarif-parkir.index')->with('error', 'Tarif Parkir gagal ditambahkan.');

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
    public function edit($id)
{
    // Ambil data berdasarkan ID
    $tarifParkir = Tarif::findOrFail($id);

    // Kirim data ke view dengan nama 'tarifParkir'
    return view('admin.tarif_parkir.update', compact('tarifParkir'));
}

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, $id) 
{ 
    // TAMBAHKAN KODE INI:
    // Hapus tanda titik (.) agar "10.000" menjadi "10000"
    $request->merge([
        'tarif_perjam' => str_replace('.', '', $request->tarif_perjam)
    ]);

    // Lanjut ke validasi seperti biasa
    $validated = $request->validate([
        'jenis_kendaraan' => 'sometimes|in:mobil,motor,lainnya',
        'tarif_perjam'    => 'sometimes|numeric|min:0'
    ]);

    try {
        $data = Tarif::findOrFail($id);
        
        // Update data
        $data->update($validated);
        
        return redirect()->route('admin.tarif-parkir.index')
                         ->with('success', 'Tarif Parkir berhasil diperbarui.');
    } catch(\Exception $e) {
        return redirect()->route('admin.tarif-parkir.index')
                         ->with('error', 'Gagal update: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Tarif::findOrFail($id);
        try{
            $data->delete();
            return redirect()->route('admin.tarif-parkir.index')->with('success', 'Tarif Parkir berhasil dihapus.');
            } catch(\Exception $e) {
            return redirect()->route('admin.tarif-parkir.index')->with('error', 'Tarif Parkir gagal dihapus.');

        }
    }
}











