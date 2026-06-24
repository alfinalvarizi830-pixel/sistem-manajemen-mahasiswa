<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Khs;

class KhsController extends Controller
{
    /**
     * =========================
     * MENAMPILKAN HALAMAN KHS
     * =========================
     */
    public function index(Request $request)
    {
        // USER LOGIN
        $user = Auth::user();

        // DATA MAHASISWA
        $mahasiswa = (object) [

            'nama' => $user->name,
            'nim'  => $user->nim ?? '-',

            'prodi' => (object) [
                'nama' => 'Sistem Informasi'
            ],

            'id' => 1

        ];

        // SEMESTER AKTIF
        $semester = $request->semester ?? 1;

        // AMBIL DATA KHS
        $khs = Khs::where('semester', $semester)->get();

        // TOTAL SKS
        $totalSks = $khs->sum('sks');

        // TOTAL MUTU
        $totalMutu = $khs->sum('mutu');

        // IPS
        $ips = $totalSks > 0
            ? round($totalMutu / $totalSks, 2)
            : 0;

        // TAMPILKAN VIEW
        return view('backend.khs.v_khs', compact(

            'mahasiswa',
            'khs',
            'semester',
            'totalSks',
            'totalMutu',
            'ips'

        ));
    }

    /**
     * =========================
     * DOWNLOAD PDF KHS
     * =========================
     */
    public function download(Request $request)
    {
        // USER LOGIN
        $user = Auth::user();

        // DATA MAHASISWA
        $mahasiswa = (object) [

            'nama' => $user->name,
            'nim'  => $user->nim ?? '-',

            'prodi' => (object) [
                'nama' => 'Sistem Informasi'
            ],

            'id' => 1

        ];

        // SEMESTER
        $semester = $request->semester ?? 1;

        // DATA KHS
        $khs = Khs::where('semester', $semester)->get();

        // LOAD PDF
        $pdf = Pdf::loadView('backend.khs.pdf', compact(

            'mahasiswa',
            'khs',
            'semester'

        ));

        // DOWNLOAD PDF
        return $pdf->download('KHS_Mahasiswa.pdf');
    }
}