<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;

class KeluhanController extends Controller
{
    public function create()
    {
        return view('backend.v_keluhan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'permasalahan' => 'required'
        ]);

        Laporan::create([
            'user_id' => auth()->id(),
            'permasalahan' => $request->permasalahan,
            'status' => 'Pending'
        ]);

        return redirect()
            ->route('keluhan.create')
            ->with('success', 'Laporan berhasil dikirim');
    }
}