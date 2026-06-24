<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Laporan; // <-- Terpasang untuk memanggil model Laporan
use Illuminate\Http\Request; // <-- Terpasang untuk menangkap input form
use Illuminate\Support\Facades\Auth; // <-- Terpasang untuk mengambil data user login

class LaporanController extends Controller
{
   public function index()
{
    // Kita panggil relasi 'user' dan 'user.mahasiswa' sekaligus
    $laporans = \App\Models\Laporan::with('user.mahasiswa')->orderBy('created_at', 'DESC')->get();

    // Data lainnya...
    $mahasiswa = \App\Models\Mahasiswa::with('prodi')->get();
    $prodi = \App\Models\Prodi::withCount('mahasiswa')->get();
    $total_mahasiswa = \App\Models\Mahasiswa::count();
    $total_prodi = \App\Models\Prodi::count();

    return view('backend.v_laporan.index', compact('laporans', 'mahasiswa', 'prodi', 'total_mahasiswa', 'total_prodi'));
}
public function destroy($id)
{
    $laporan = \App\Models\Laporan::findOrFail($id);
    $laporan->delete();
    return redirect()->back()->with('success', 'Laporan berhasil dihapus!');
}
    // ==========================================================
    // KODE UNTUK SISI MAHASISWA
    // ==========================================================

    // 1. Menampilkan halaman form laporan di mahasiswa
    public function createMahasiswa()
{
    $laporans = Laporan::where('user_id', Auth::id())
                ->orderBy('created_at', 'DESC')
                ->get();

    return view('backend.v_keluhan.create', compact('laporans'));
}

    // 2. Menyimpan data laporan dari mahasiswa ke database
    public function store(Request $request)
{
    // 1. Validasi input keluhan
    $request->validate([
        'permasalahan' => 'required|string',
    ]);

    // 2. Simpan data ke tabel laporan
    Laporan::create([
        'user_id'      => Auth::id(), // <-- KUNCI UTAMA: Menyimpan ID Mahasiswa yang login
        'permasalahan' => $request->permasalahan,
        'status'       => 'Pending',  // Otomatis berstatus pending di awal
    ]);

    return redirect()->back()->with('success', 'Keluhan akademik kamu berhasil dikirim!');
}
public function riwayatMahasiswa()
{
    // Ambil laporan yang user_id-nya sama dengan user yang sedang login
    $laporans = \App\Models\Laporan::where('user_id', Auth::id())
                ->orderBy('created_at', 'DESC')
                ->get();

    return view('backend.v_keluhan.riwayat', compact('laporans'));
}
    // ==========================================================
    // [BARU] KODE UNTUK UPDATE STATUS OLEH ADMIN
    // ==========================================================
   public function updateStatus(Request $request, $id)
{
    // 1. Cari data laporan berdasarkan ID
    $laporan = \App\Models\Laporan::findOrFail($id);

    // 2. Update status dengan nilai dari dropdown
    $laporan->status = $request->status;

    // 3. Simpan ke database
    $laporan->save();

    // 4. Kembali ke halaman sebelumnya dengan pesan sukses
    return redirect()->back()->with('success', 'Status laporan berhasil diperbarui!');
}
}