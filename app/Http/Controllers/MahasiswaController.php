<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('prodi')->orderBy('nim', 'ASC')->get();
        return view('backend.v_mahasiswa.index', compact('mahasiswas')); 
    }

    public function create()
    {
        $prodi = Prodi::all();
        return view('backend.v_mahasiswa.create', compact('prodi')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'      => 'required|unique:mahasiswa,nim',
            'nama'     => 'required',
            'prodi_id' => 'required',
            'angkatan' => 'required',
            'alamat'   => 'nullable',
        ]);

        $data = $request->only(['nim', 'nama', 'prodi_id', 'angkatan', 'alamat']);
        
        $data['email'] = $request->nim . '@student.ubsi.ac.id';
        $data['password'] = Hash::make($request->nim);
        $data['role'] = 'mahasiswa';

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        // Variabel diubah menjadi $mahasiswa agar sinkron dengan file Blade
        $mahasiswa = Mahasiswa::findOrFail($id);
        $prodi = Prodi::all();
        return view('backend.v_mahasiswa.edit', compact('mahasiswa', 'prodi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim'      => 'required',
            'nama'     => 'required',
            'prodi_id' => 'required',
            'angkatan' => 'required',
        ]);

        // Variabel diubah menjadi $mahasiswa
        $mahasiswa = Mahasiswa::findOrFail($id);
        
        $data = $request->only(['nim', 'nama', 'prodi_id', 'angkatan', 'alamat']);

        if ($request->nim != $mahasiswa->nim) {
            $data['email'] = $request->nim . '@student.ubsi.ac.id';
            $data['password'] = Hash::make($request->nim);
        }

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus');
    }
}