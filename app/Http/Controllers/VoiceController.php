<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VoiceController extends Controller
{
    public function transcribe(Request $request)
    {
        return response()->json([
            'success' => true,
            'text' => 'Voice berhasil diterima'
        ]);
    }
}