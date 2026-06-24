<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class KartuController extends Controller
{
    public function download()
    {
        // 1. Ambil data user yang sedang login
        $user = auth()->user();

        // 2. KODE YANG DIUBAH: Ganti target view ke file 'pdf' baru
        // Kita arahkan ke 'backend.v_mahasiswa.pdf'
        $pdf = Pdf::loadView(
            'backend.v_mahasiswa.pdf',
            compact('user')
        );

        // 3. Download file PDF dengan nama yang rapi berdasarkan NIM mahasiswa
        return $pdf->download('Kartu_Mahasiswa_' . $user->nim . '.pdf');
    }
}