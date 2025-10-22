<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;

class DataFakultasController extends Controller
{
    public function index()
    {
        $fakultas = Fakultas::latest()->get();
        return view('datafakultas', compact('fakultas'));
    }

    public function create()
    {
        return view('createfakultas');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_fakultas' => 'required|string|max:255',
            'kode_fakultas' => 'required|string|max:10|unique:fakultas',
            'dekan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string'
        ]);

        Fakultas::create($validated);

        return redirect()->route('datafakultas.index')
                         ->with('success', 'Data fakultas berhasil ditambahkan!');
    }
     // Method untuk halaman pilihan fakultas yang akan diedit
    public function editIndex()
    {
        $fakultas = Fakultas::latest()->get();
        return view('editfakultasindex', compact('fakultas'));
    }

    // Method untuk form edit fakultas
    public function edit($id)
    {
        $fakultas = Fakultas::findOrFail($id);
        return view('editfakultas', compact('fakultas'));
    }

    // Method untuk update data fakultas
    public function update(Request $request, $id)
    {
        $fakultas = Fakultas::findOrFail($id);
        
        $validated = $request->validate([
            'nama_fakultas' => 'required|string|max:255',
            'kode_fakultas' => 'required|string|max:10|unique:fakultas,kode_fakultas,' . $id,
            'dekan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string'
        ]);

        $fakultas->update($validated);

        return redirect()->route('datafakultas.index')
                         ->with('success', 'Data fakultas berhasil diperbarui!');
    }

    // Method untuk hapus data fakultas
    public function destroy($id)
    {
        $fakultas = Fakultas::findOrFail($id);
        $fakultas->delete();

        return redirect()->route('datafakultas.index')
                         ->with('success', 'Data fakultas berhasil dihapus!');
    }

}
