<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodi = Prodi::withCount('mahasiswa')->get();
        return view('backend.v_prodi.index', compact('prodi'));
    }

    public function create()
    {
        return view('backend.v_prodi.create');
    }

    // 🔥 FIX BAGIAN INI (TAMBAH PRODI)
    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => 'required',
        ], [
            'nama_prodi.required' => 'Nama prodi wajib diisi',
        ]);

        Prodi::create([
            'nama_prodi' => $request->nama_prodi
        ]);

        return redirect()->route('prodi.index')
            ->with('success', '🎉 Prodi berhasil ditambahkan!');
    }

    public function edit(Prodi $prodi)
    {
        return view('backend.v_prodi.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        // 🔥 HANYA VALIDASI NAMA PRODI
        $request->validate([
            'nama_prodi' => 'required',
        ], [
            'nama_prodi.required' => 'Nama prodi wajib diisi',
        ]);

        // 🔥 HANYA UPDATE NAMA PRODI
        $prodi->update([
            'nama_prodi' => $request->nama_prodi
        ]);

        return redirect()->route('prodi.index')
            ->with('success', '✏️ Nama prodi berhasil diperbarui!');
    }

    public function destroy(Prodi $prodi)
    {
        if ($prodi->mahasiswa()->count() > 0) {
            return redirect()->route('prodi.index')
                ->with('error', '⚠️ Prodi tidak bisa dihapus karena masih digunakan mahasiswa!');
        }

        $prodi->delete();

        return redirect()->route('prodi.index')
            ->with('success', '🗑️ Prodi berhasil dihapus!');
    }
}