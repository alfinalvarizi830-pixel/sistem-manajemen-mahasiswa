<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect ke halaman login Google
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->with([
                'prompt' => 'select_account'
            ])
            ->redirect();
    }

    /**
     * Callback setelah login Google berhasil
     */
   public function callback()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        // 1. Cari user berdasarkan google_id atau email Google yang masuk
        $user = User::where('google_id', $googleUser->id)
                    ->orWhere('email', $googleUser->email)
                    ->first();

        // 2. Jika user belum ada sama sekali di database, baru buat baru
        if (!$user) {
            $user = User::create([
                'nim' => '19240820', // 🔥 Set NIM asli kamu di sini sebagai default jika mendaftar baru
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'password' => bcrypt('12345678'),
                'role' => 'mahasiswa',
            ]);
        } else {
            // 3. 🔥 JIKA USER KETEMU, UPDATE GOOGLE ID & EMAILNYA BIAR SINKRON
            $user->update([
                'google_id' => $googleUser->id,
                'email' => $googleUser->email
            ]);
        }

        // Login user
        Auth::login($user, true);

        // Refresh session
        session()->regenerate();

        // Redirect ke dashboard
        return redirect('/dashboard');
    }
}