<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Mahasiswa;

class NilaiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL DATA NILAI
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $nilai = Nilai::with('mahasiswa')
            ->latest()
            ->get();

        return view('nilai.index', compact('nilai'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH NILAI
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $mahasiswa = Mahasiswa::all();

        return view('nilai.create', compact('mahasiswa'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN NILAI
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([

            'mahasiswa_id' => 'required',
            'kode_matkul'  => 'required',
            'mata_kuliah'  => 'required',
            'sks'          => 'required',
            'nilai'        => 'required',

        ]);

        /*
        |--------------------------------------------------------------------------
        | HITUNG MUTU
        |--------------------------------------------------------------------------
        */

        $mutu = 0;

        if ($request->nilai == 'A') {

            $mutu = 4 * $request->sks;

        } elseif ($request->nilai == 'B') {

            $mutu = 3 * $request->sks;

        } elseif ($request->nilai == 'C') {

            $mutu = 2 * $request->sks;

        } elseif ($request->nilai == 'D') {

            $mutu = 1 * $request->sks;

        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        Nilai::create([

            'mahasiswa_id' => $request->mahasiswa_id,
            'kode_matkul'  => $request->kode_matkul,
            'mata_kuliah'  => $request->mata_kuliah,
            'sks'          => $request->sks,
            'nilai'        => $request->nilai,
            'mutu'         => $mutu,
            'semester'     => $request->semester,

        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Nilai berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);

        $mahasiswa = Mahasiswa::all();

        return view('nilai.edit', compact('nilai', 'mahasiswa'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE NILAI
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);

        $mutu = 0;

        if ($request->nilai == 'A') {

            $mutu = 4 * $request->sks;

        } elseif ($request->nilai == 'B') {

            $mutu = 3 * $request->sks;

        } elseif ($request->nilai == 'C') {

            $mutu = 2 * $request->sks;

        } elseif ($request->nilai == 'D') {

            $mutu = 1 * $request->sks;

        }

        $nilai->update([

            'mahasiswa_id' => $request->mahasiswa_id,
            'kode_matkul'  => $request->kode_matkul,
            'mata_kuliah'  => $request->mata_kuliah,
            'sks'          => $request->sks,
            'nilai'        => $request->nilai,
            'mutu'         => $mutu,
            'semester'     => $request->semester,

        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Nilai berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS NILAI
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);

        $nilai->delete();

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus');
    }
}