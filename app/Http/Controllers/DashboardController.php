<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |------------------------------------------------------------------
        | JIKA ROLE MAHASISWA
        |------------------------------------------------------------------
        | Langsung tampilkan dashboard profile mahasiswa
        */
        if (auth()->user()->role == 'mahasiswa') {

            return view('backend.v_mahasiswa.index');
        }

        /*
        |------------------------------------------------------------------
        | DASHBOARD ADMIN
        |------------------------------------------------------------------
        */

        // TOTAL DATA
        $total_mahasiswa = Mahasiswa::count();
        $total_prodi     = Prodi::count();
        $total_user      = User::count();

        // TOTAL ANGKATAN UNIK
        $total_angkatan = Mahasiswa::distinct('angkatan')
            ->count('angkatan');

        // DATA MAHASISWA TERBARU
        $mahasiswa = Mahasiswa::latest()
            ->take(10)
            ->get();

        /*
        |------------------------------------------------------------------
        | DATA BAR CHART (ANGKATAN)
        |------------------------------------------------------------------
        */
        $tahunData = Mahasiswa::selectRaw('angkatan, COUNT(*) as total')
            ->whereNotNull('angkatan')
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'asc')
            ->get();

        $label_tahun    = $tahunData->pluck('angkatan');
        $data_mahasiswa = $tahunData->pluck('total');

        /*
        |------------------------------------------------------------------
        | DATA DOUGHNUT CHART (PRODI)
        |------------------------------------------------------------------
        */
        $prodiData = Prodi::withCount('mahasiswa')->get();

        $label_prodi = $prodiData->pluck('nama_prodi');
        $data_prodi  = $prodiData->pluck('mahasiswa_count');

        /*
        |------------------------------------------------------------------
        | RETURN VIEW ADMIN
        |------------------------------------------------------------------
        */
        return view('backend.v_beranda.index', compact(
            'total_mahasiswa',
            'total_prodi',
            'total_user',
            'total_angkatan',
            'mahasiswa',
            'label_tahun',
            'data_mahasiswa',
            'label_prodi',
            'data_prodi'
        ));
    }
}