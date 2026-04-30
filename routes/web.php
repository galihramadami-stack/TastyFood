<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Admin\GaleriController; 
use App\Models\User;
use App\Models\News;
use App\Models\Gallery;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ProfileController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN PUBLIK (DEPAN) ---
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', function () { return view('tentang'); });
Route::get('/kontak', function () { return view('kontak'); })->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// --- PERBAIKAN: Route Berita & Galeri Depan (Tembak ke Controller) ---
// Biar data yang diinput Admin muncul di sini
Route::get('/berita', [BeritaController::class, 'indexFront'])->name('berita.front');
Route::get('/galeri', [GaleriController::class, 'indexFront'])->name('galeri.front');


// --- AUTH ROUTES ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login Google
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


// --- HALAMAN ADMIN (HANYA BISA DIAKSES JIKA SUDAH LOGIN SEBAGAI ADMIN) ---
Route::middleware(['auth', 'admin'])->group(function () {
    
    // DASHBOARD ADMIN
    Route::get('/dashboard', function () {
        // Ambil jumlah data untuk statistik di dashboard
        $totalUser   = User::count(); 
        $totalBerita = News::count(); 
        $totalFoto   = Gallery::count(); 

        // Data terbaru untuk tabel/list di dashboard
        $recentNews = News::latest()->take(5)->get();
        $recentGalleries = Gallery::latest()->take(8)->get();

        return view('dashboard', compact(
            'totalUser', 
            'totalBerita', 
            'totalFoto', 
            'recentNews', 
            'recentGalleries'
        ));
    })->name('dashboard');

    // CRUD KELOLA BERITA
    Route::resource('dashboard/berita', BeritaController::class)->names([
        'index'   => 'berita.index',
        'create'  => 'berita.create',
        'store'   => 'berita.store',
        'show'    => 'berita.show',
        'edit'    => 'berita.edit',
        'update'  => 'berita.update',
        'destroy' => 'berita.destroy',
    ]);

    // CRUD KELOLA GALERI
    Route::resource('dashboard/galeri', GaleriController::class)->names([
        'index'   => 'galeri.index',
        'create'  => 'galeri.create',
        'store'   => 'galeri.store',
        'show'    => 'galeri.show',
        'edit'    => 'galeri.edit',
        'update'  => 'galeri.update',
        'destroy' => 'galeri.destroy',
    ]);

    // KELOLA PESAN KONTAK
    Route::get('/dashboard/messages', [ContactController::class, 'index'])->name('admin.messages.index');
    Route::delete('/dashboard/messages/{id}', [ContactController::class, 'destroy'])->name('admin.messages.destroy');

    // KELOLA USER
    Route::get('/dashboard/users', function () {
        $users = App\Models\User::all();
        return view('admin.users', compact('users'));
    })->name('admin.users');

    // Hapus User
    Route::delete('/dashboard/users/{id}', function ($id) {
        App\Models\User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus');
    })->name('admin.users.destroy');

    // Block/Unblock User
    Route::patch('/dashboard/users/{id}/block', function ($id) {
        $user = App\Models\User::findOrFail($id);
        $user->is_blocked = !$user->is_blocked;
        $user->save();
        return back()->with('success', 'Status user berhasil diperbarui');
    })->name('admin.users.block');

    // PROFIL ADMIN
    Route::get('/dashboard/profile', [ProfileController::class, 'index'])->name('admin.profile');
    Route::put('/dashboard/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    
});

Route::get('/create-symlink', function () {
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    return 'Storage link created successfully. Silakan refresh halaman sebelumnya.';
});
