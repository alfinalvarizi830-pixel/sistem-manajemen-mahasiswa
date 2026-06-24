<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    LoginController,
    DashboardController,
    MahasiswaController,
    ProdiController,
    LaporanController,
    ProfileController,
    GoogleController,
    AuthController,
    KhsController,
    VoiceController,
    NilaiController,
    PengumumanController,
    KartuController
};

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('frontend.beranda');
})->name('home');


/*
|--------------------------------------------------------------------------
| GUEST ROUTES (BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    Route::get('/login', [LoginController::class, 'loginPage'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.authenticate');


    /*
    |--------------------------------------------------------------------------
    | GOOGLE LOGIN
    |--------------------------------------------------------------------------
    */
    Route::get('/auth/google', [GoogleController::class, 'redirect'])
        ->name('auth.redirect');

    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
        ->name('auth.callback');


    /*
    |--------------------------------------------------------------------------
    | BARCODE LOGIN
    |--------------------------------------------------------------------------
    */
    Route::post('/scan-login', [AuthController::class, 'scanLogin'])
        ->name('scan.login');

    
    Route::get('/register', [LoginController::class, 'registerPage'])
        ->name('register');

    // Memproses data pendaftaran yang dikirim dari form
    Route::post('/register', [LoginController::class, 'registerStore'])
        ->name('register.store');

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Sisi Mahasiswa untuk melihat riwayat
Route::get('/mahasiswa/riwayat', [LaporanController::class, 'riwayatMahasiswa'])
    ->name('mahasiswa.laporan.riwayat');

    /*
    |--------------------------------------------------------------------------
    | VOICE TRANSCRIBE
    |--------------------------------------------------------------------------
    */
    Route::post('/voice/transcribe', [VoiceController::class, 'transcribe']);


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/beranda', [DashboardController::class, 'index'])
        ->name('beranda');
    
    Route::get('/mahasiswa/dashboard', [DashboardController::class, 'index'])
        ->name('mahasiswa.dashboard');


    /*
    |--------------------------------------------------------------------------
    | MAHASISWA
    |--------------------------------------------------------------------------
    */
    Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | NILAI
    |--------------------------------------------------------------------------
    */
    Route::resource('nilai', NilaiController::class);


    /*
    |--------------------------------------------------------------------------
    | PENGUMUMAN
    |--------------------------------------------------------------------------
    */
    Route::resource('pengumuman', PengumumanController::class);


    /*
    |--------------------------------------------------------------------------
    | KHS
    |--------------------------------------------------------------------------
    */
    Route::get('/khs', [KhsController::class, 'index'])
        ->name('khs.index');

    Route::get('/download-khs', [KhsController::class, 'download'])
        ->name('khs.download');


    /*
    |--------------------------------------------------------------------------
    | JADWAL KULIAH & KARTU MAHASISWA
    |--------------------------------------------------------------------------
    */
    Route::get('/jadwal-kuliah', function () {
        return view('backend.v_mahasiswa.jadwal');
    })->name('jadwal.kuliah');

    Route::get('/kartu-mahasiswa', function () {
        return view('backend.v_mahasiswa.kartu');
    })->name('kartu.mahasiswa');

    Route::get('/download-kartu', [KartuController::class, 'download'])
        ->name('kartu.download');


    /*
    |--------------------------------------------------------------------------
    | PROGRAM STUDI
    |--------------------------------------------------------------------------
    */
    Route::resource('prodi', ProdiController::class);


    /*
    |--------------------------------------------------------------------------
    | MANAGEMENT FITUR KELUHAN / LAPORAN MAHASISWA
    |--------------------------------------------------------------------------
    */
    // Sisi Admin (Melihat Keluhan & Mengubah Status)
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
        
    // Hapus salah satu yang duplikat, cukup simpan yang ini:
Route::put('/laporan/{id}/status', [LaporanController::class, 'updateStatus'])
     ->name('laporan.updateStatus');
     
    Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');

    // Sisi Mahasiswa (Membuka Form Keluhan & Mengirim Data)
    Route::get('/mahasiswa/laporan', [LaporanController::class, 'createMahasiswa'])
        ->name('mahasiswa.laporan.create');
        
    Route::post('/mahasiswa/laporan', [LaporanController::class, 'store'])
        ->name('mahasiswa.laporan.store');


    /*
    |--------------------------------------------------------------------------
    | STATUS MAHASISWA
    |--------------------------------------------------------------------------
    */
    Route::get('/status-mahasiswa', function () {
        return view('backend.v_status.index');
    })->name('status.index');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');
    
    Route::post('/profile/upload-photo', [ProfileController::class, 'uploadPhoto'])
        ->name('profile.uploadPhoto');

    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])
        ->name('profile.updatePassword');


    /*
    |--------------------------------------------------------------------------
    | TEST AUTH
    |--------------------------------------------------------------------------
    */
    Route::get('/test-auth', function () {
        return response()->json([
            'check' => auth()->check(),
            'user'  => auth()->user()
        ]);
    });

});