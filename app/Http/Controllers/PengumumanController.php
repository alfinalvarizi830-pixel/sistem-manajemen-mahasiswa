<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN SEMUA PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $pengumuman = Pengumuman::latest()->get();

        return view('backend.pengumuman.index', compact('pengumuman'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('backend.pengumuman.create');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required',
            'isi'     => 'required',
            'tanggal' => 'required',
            'status'  => 'required',
        ]);

        Pengumuman::create([

            'judul'   => $request->judul,
            'isi'     => $request->isi,
            'tanggal' => $request->tanggal,
            'status'  => $request->status,

        ]);

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function show(string $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        return view('backend.pengumuman.show', compact('pengumuman'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function edit(string $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        return view('backend.pengumuman.edit', compact('pengumuman'));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul'   => 'required',
            'isi'     => 'required',
            'tanggal' => 'required',
            'status'  => 'required',
        ]);

        $pengumuman = Pengumuman::findOrFail($id);

        $pengumuman->update([

            'judul'   => $request->judul,
            'isi'     => $request->isi,
            'tanggal' => $request->tanggal,
            'status'  => $request->status,

        ]);

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil diupdate');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    public function destroy(string $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $pengumuman->delete();

        return redirect()
            ->route('pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus');
    }
}