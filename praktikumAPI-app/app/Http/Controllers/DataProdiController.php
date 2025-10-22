<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class DataProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::latest()->get();
        return view('dataprodi', compact('prodis'));
    }

    public function create()
    {
        // Ambil semua nama fakultas untuk dropdown
        $fakultas = Fakultas::pluck('nama_fakultas', 'nama_fakultas');
        return view('createprodi', compact('fakultas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'kode_prodi' => 'required|string|max:10|unique:prodis',
            'nama_fakultas' => 'required|string|max:255',
            'jenjang' => 'required|string|max:10',
            'akreditasi' => 'required|string|max:1',
            'kaprodi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string'
        ]);

        Prodi::create($validated);

        return redirect()->route('dataprodi.index')
                         ->with('success', 'Data prodi berhasil ditambahkan!');
    }
     // Method untuk halaman pilihan prodi yang akan diedit
    public function editIndex()
    {
        $prodis = Prodi::latest()->get();
        return view('editprodiindex', compact('prodis'));
    }

    // Method untuk form edit prodi
    public function edit($id)
    {
        $prodi = Prodi::findOrFail($id);
        return view('editprodi', compact('prodi'));
    }

    // Method untuk update data prodi
    public function update(Request $request, $id)
    {
        $prodi = Prodi::findOrFail($id);
        
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'kode_prodi' => 'required|string|max:10|unique:prodis,kode_prodi,' . $id,
            'nama_fakultas' => 'required|string|max:255',
            'jenjang' => 'required|string|max:10',
            'akreditasi' => 'required|string|max:1',
            'kaprodi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string'
        ]);

        $prodi->update($validated);

        return redirect()->route('dataprodi.index')
                         ->with('success', 'Data prodi berhasil diperbarui!');
    }

    // Method untuk hapus data prodi
    public function destroy($id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->delete();

        return redirect()->route('dataprodi.index')
                         ->with('success', 'Data prodi berhasil dihapus!');
    }

}