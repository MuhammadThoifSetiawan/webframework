<?php

namespace App\Http\Controllers;

use App\Models\Dosen; // Tambahkan baris ini
use Illuminate\Http\Request;

class DatadosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::all();
        return view('datadosen', compact('dosens'));
    }
    
    public function create()
    {
        return view('createdosen');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|max:20|unique:dosens',
            'email' => 'required|email|max:255|unique:dosens',
            'telepon' => 'required|string|max:15',
            'fakultas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255'
        ]);

        Dosen::create($validated);

        return redirect()->route('datadosen.index')
                         ->with('success', 'Data dosen berhasil ditambahkan!');
    }
    // Method untuk halaman pilihan dosen yang akan diedit
    public function editIndex()
{
    $dosens = Dosen::latest()->get(); // Mengambil collection (jamak)
    return view('editdosensindex', compact('dosens')); // Variabel 'dosens' (jamak)
}

    // Method untuk form edit dosen
    public function edit($id)
{
    $dosen = Dosen::findOrFail($id);
    return view('editdosen', compact('dosen')); // Pastikan variabelnya 'dosen' (tunggal)
}

    // Method untuk update data dosen
    public function update(Request $request, $id)
    {
        $dosen = Dosen::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|max:20|unique:dosens,nidn,' . $id,
            'email' => 'required|email|max:255|unique:dosens,email,' . $id,
            'telepon' => 'required|string|max:15',
            'fakultas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255'
        ]);

        $dosen->update($validated);

        return redirect()->route('datadosen.index')
                         ->with('success', 'Data dosen berhasil diperbarui!');
    }

    // Method untuk hapus data dosen
    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);
        $dosen->delete();

        return redirect()->route('datadosen.index')
                         ->with('success', 'Data dosen berhasil dihapus!');
    }

}