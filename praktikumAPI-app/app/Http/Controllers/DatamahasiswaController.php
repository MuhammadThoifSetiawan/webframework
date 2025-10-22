<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa; // Tambahkan baris ini
use Illuminate\Http\Request;

class DatamahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('datamahasiswa', compact('mahasiswas'));
    }
    
    public function create()
    {
        return view('createmahasiswa');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:15|unique:mahasiswas',
            'email' => 'required|email|max:255|unique:mahasiswas',
            'telepon' => 'required|string|max:15',
            'fakultas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'angkatan' => 'required|integer|digits:4|min:2000|max:' . date('Y')
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('datamahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }
     // Method untuk halaman pilihan mahasiswa yang akan diedit
    public function editIndex()
    {
        $mahasiswas = Mahasiswa::latest()->get();
        return view('editmahasiswasindex', compact('mahasiswas'));
    }

    // Method untuk form edit mahasiswa
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('editmahasiswa', compact('mahasiswa'));
    }

    // Method untuk update data mahasiswa
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:15|unique:mahasiswas,nim,' . $id,
            'email' => 'required|email|max:255|unique:mahasiswas,email,' . $id,
            'telepon' => 'required|string|max:15',
            'fakultas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'angkatan' => 'required|integer|digits:4|min:2000|max:' . date('Y')
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('datamahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // Method untuk hapus data mahasiswa
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('datamahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus!');
    }

}