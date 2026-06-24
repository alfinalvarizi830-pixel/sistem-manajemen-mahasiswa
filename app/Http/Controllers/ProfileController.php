<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna yang sedang login.
     */
    public function index()
    {
        $user = Auth::user();
        // Mengirim data user ke view profile
        return view('backend.v_profile.index', compact('user'));
    }

    /**
     * Proses mengubah password dari lama ke baru.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'old_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        // Memeriksa apakah password lama benar
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama tidak sesuai.']);
        }

        // Mengupdate password di database
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function uploadPhoto(Request $request)
    {
    $request->validate([
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $file = $request->file('photo');

    // Membuat nama file unik
    $filename = time() . '.' . $file->getClientOriginalExtension();

    // Memindahkan file ke public/images
    $file->move(public_path('images'), $filename);

    // Update database user login
    $user = Auth::user();
    $user->photo = $filename;
    $user->save();

    return back()->with('success', 'Foto profil berhasil diupload!');
    }
}