<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo Laravel';
});

Route::get('/waktu', function () {
    return date('H:i:s');
});

Route::get('/profil/{nama}', function ($nama) {
    return 'Nama saya ' . $nama;
});

Route::get('/kategori/{nama?}', function ($nama = 'Umum') {
    return 'Kategori: ' . $nama;
});

Route::get('/kelas/{kode}/mahasiswa/{nim}', function ($kode, $nim) {
    return 'Kode kelas: ' . $kode . ', NIM: ' . $nim;
});

Route::get('/artikel/{id}', function ($id) {
    return 'Artikel dengan ID: ' . $id;
})->whereNumber('id');

Route::get('/pengguna/{username}', function ($username) {
    return 'Username: ' . $username;
})->whereAlpha('username');

Route::get('/kode/{kode}', function ($kode) {
    return 'Kode: ' . $kode;
})->where('kode', '[A-Z]{3}[0-9]{2}');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// Route mahasiswa
Route::get('/mahasiswa', [App\Http\Controllers\MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.daftar');

Route::get('/mahasiswa/{nim}', [App\Http\Controllers\MahasiswaController::class, 'detail'])
    ->name('mahasiswa.detail');

Route::get('/profil', [App\Http\Controllers\MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

// Route admin
Route::get('/admin/dashboard', function () {
    return 'Halaman Dashboard Admin';
})->name('admin.dashboard');

Route::get('/admin/pengaturan', function () {
    return 'Halaman Pengaturan Admin';
})->name('admin.pengaturan');

// Redirect
Route::redirect('/beranda', '/');

// Route daftar dan detail jurusan
Route::get('/jurusan', [JurusanController::class, 'index']);
Route::get('/jurusan/{id}', [JurusanController::class, 'show']);

Route::get('/jurusan', [JurusanController::class, 'index'])
->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
->name('jurusan.store');

// Route Mata Kuliah
Route::get('/matakuliah', [MataKuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MataKuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MataKuliahController::class, 'show'])
    ->whereNumber('id')
    ->name('matakuliah.show');

Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');

Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');

Route::get('/jurusan/{jurusan}/edit',
    [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{jurusan}',
    [JurusanController::class, 'update'])
    ->name('jurusan.update');

Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
    ->name('jurusan.show');