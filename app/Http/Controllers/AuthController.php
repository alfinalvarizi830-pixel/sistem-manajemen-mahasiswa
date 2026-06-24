<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // =========================================
    // GOOGLE LOGIN
    // =========================================
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {

            $googleUser = Socialite::driver('google')->user();

            // VALIDASI EMAIL
            if (!$googleUser->getEmail()) {

                return redirect()->route('login')
                    ->with('error', 'Email Google tidak ditemukan');

            }

            // CEK / BUAT USER
            $user = User::updateOrCreate(

                ['email' => $googleUser->getEmail()],

                [
                    'name' => $googleUser->getName(),

                    // DEFAULT ROLE MAHASISWA
                    'role' => 'mahasiswa',

                    'google_id' => $googleUser->getId(),

                    'password' => bcrypt('google-login'),
                ]

            );

            // LOGIN USER
            Auth::login($user);

            // REGENERATE SESSION
            $request->session()->regenerate();

            // REDIRECT BERDASARKAN ROLE
            if ($user->role == 'admin') {
                return redirect('/beranda');
            }

            if ($user->role == 'mahasiswa') {
                return redirect('/dashboard');
            }

            return redirect('/');

        } catch (\Exception $e) {

            return redirect()->route('login')
                ->with('error', 'Login Google gagal');

        }
    }

    // =========================================
    // LOGIN DENGAN BARCODE (UNIVERSAL ACCESS)
    // =========================================
    public function scanLogin(Request $request)
    {
        // AMBIL INPUT BARCODE
        $barcode = $request->barcode;

        // 1. CEK SAKTI: Apakah isi barcode cocok dengan teks akses umum?
        // Ganti 'SIMAHA_PUBLIC_ACCESS' sesuai isi teks gambar barcode barumu nanti
        if ($barcode === 'SIMAHA_PUBLIC_ACCESS') {
            
            // 2. Cari akun default berdasarkan email agar tidak terikat NIM
            // Ganti email di bawah ini dengan email akun Alvin yang ada di database
            $user = User::where('email', 'alfinalvarizi830@gmail.com')->first();

            if ($user) {
                // Langsung bypass login
                Auth::login($user);
                $request->session()->regenerate();

                $redirect = '/dashboard';
                if ($user->role == 'admin') {
                    $redirect = '/beranda';
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Login Berhasil via Barcode Akses Umum',
                    'redirect' => $redirect
                ]);
            }
        }

        // 3. LOGIC LAMA (FALLBACK): Jika barcode yang di-scan adalah NIM biasa
        $user = User::where('nim', $barcode)->first();

        // JIKA USER DITEMUKAN
        if ($user) {

            // LOGIN USER
            Auth::login($user);

            // REGENERATE SESSION
            $request->session()->regenerate();

            // REDIRECT BERDASARKAN ROLE
            $redirect = '/';

            if ($user->role == 'admin') {
                $redirect = '/beranda';
            }

            if ($user->role == 'mahasiswa') {
                $redirect = '/dashboard';
            }

            // RESPONSE BERHASIL
            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'redirect' => $redirect
            ]);

        }

        // RESPONSE GAGAL
        return response()->json([
            'success' => false,
            'message' => 'Barcode tidak ditemukan'
        ]);
    }
}