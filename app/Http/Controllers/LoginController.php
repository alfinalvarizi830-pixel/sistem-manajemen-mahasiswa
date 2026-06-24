<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN PAGE
    |--------------------------------------------------------------------------
    */

    public function loginPage()
    {
        if (Auth::check()) {

            // 🔥 REDIRECT BERDASARKAN ROLE

            if (auth()->user()->role == 'admin') {

                return redirect()->route('beranda');

            } else {

                return redirect('/mahasiswa/dashboard');

            }
        }

        return view('backend.v_login.login');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN MANUAL
    |--------------------------------------------------------------------------
    */

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([

            'nim'      => ['required'],
            'password' => ['required'],

        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // 🔥 REDIRECT SESUAI ROLE

            if (auth()->user()->role == 'admin') {

                return redirect()->route('beranda');

            } else {

                return redirect('/mahasiswa/dashboard');

            }
        }

        return back()->withErrors([

            'nim' => 'NIM atau Password salah'

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE REDIRECT
    |--------------------------------------------------------------------------
    */

    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE CALLBACK
    |--------------------------------------------------------------------------
    */

    public function callback(Request $request)
    {
        try {

            $googleUser = Socialite::driver('google')
                ->stateless()
                ->user();

            if (!$googleUser->getEmail()) {

                return redirect()->route('login')
                    ->with('error', 'Email Google tidak ditemukan');
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE / UPDATE USER
            |--------------------------------------------------------------------------
            */

            $user = User::updateOrCreate(

                ['email' => $googleUser->getEmail()],

                [

                    'name' => $googleUser->getName(),

                    'password' => Hash::make('google-login'),

                    // 🔥 DEFAULT GOOGLE LOGIN = MAHASISWA
                    'role' => 'mahasiswa',

                    // OPTIONAL
                    'google_id' => $googleUser->getId(),

                ]
            );

            /*
            |--------------------------------------------------------------------------
            | LOGIN USER
            |--------------------------------------------------------------------------
            */

            Auth::login($user, true);

            $request->session()->regenerate();

            Log::info('LOGIN GOOGLE SUCCESS: ' . $user->email);

            /*
            |--------------------------------------------------------------------------
            | REDIRECT BERDASARKAN ROLE
            |--------------------------------------------------------------------------
            */

            if ($user->role == 'admin') {

                return redirect()->route('beranda');

            } else {

                return redirect('/mahasiswa/dashboard');

            }

        } catch (\Exception $e) {

            Log::error('LOGIN GOOGLE ERROR: ' . $e->getMessage());

            return redirect()->route('login')
                ->with('error', 'Login Google gagal: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');

        
    }

    public function registerPage()
    {
        // Menampilkan halaman form pendaftaran mahasiswa
        return view('backend.v_login.register');
    }

    public function registerStore(Request $request)
    {
        // 1. Validasi inputan dari form pendaftaran
        $request->validate([
            'name'     => 'required|string|max:255',
            'nim'      => 'required|unique:users,nim', 
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed', 
            'role'     => 'required|in:admin,mahasiswa', // 👈 TAMBAHKAN BARIS INI
        ]);

        // 2. Simpan data baru ke database MySQL
        $user = User::create([
            'name'     => $request->name,
            'nim'      => $request->nim,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role, // 👈 UBAH BAGIAN INI (dari 'mahasiswa' jadi $request->role)
        ]);

        // 3. Otomatis login setelah berhasil daftar
        Auth::login($user);

        // 4. Alihkan halaman secara dinamis berdasarkan role akun baru (UBAH BAGIAN INI)
        // 👇 TAMBAHKAN LOGIKA IF-ELSE INI
        if ($user->role == 'admin') {
            return redirect()->route('beranda')->with('success', 'Pendaftaran akun Admin baru berhasil!');
        } else {
            return redirect('/mahasiswa/dashboard')->with('success', 'Pendaftaran akun Mahasiswa baru berhasil!');
        }
    }
}