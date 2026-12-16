<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KasirController;
use App\Http\Middleware\Peran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => Auth::check() ? redirect('/' . Auth::user()->role) : view('login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth', Peran::class . ':admin'])->prefix('admin')->controller(AdminController::class)->group(function () {
    Route::get('/', 'dashboard');
    Route::get('/pendaftaran', 'pendaftaran');
    Route::post('/pasien', 'simpanPasien');
    Route::post('/kepesertaan', 'simpanKepesertaan');
    Route::post('/kepesertaan/{id}/toggle', 'toggleKepesertaan');
    Route::post('/kunjungan', 'simpanKunjungan');
    Route::post('/kunjungan/{id}/batal', 'batal');
    Route::get('/jadwal', 'jadwal');
    Route::post('/jadwal', 'simpanJadwal');
    Route::post('/jadwal/{id}/kehadiran', 'kehadiran');
    Route::post('/pindah', 'pindah');
    Route::get('/pemindahan', 'pemindahan');
    Route::get('/master', 'master');
    Route::post('/master/{jenis}', 'simpanMaster');
    Route::get('/laporan', 'laporan');
    Route::get('/laporan/export', 'exportLaporan');
    Route::get('/rekam-medis/{idPasien}', 'rekamMedis');
});
Route::middleware(['auth', Peran::class . ':dokter'])->prefix('dokter')->controller(DokterController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/jadwal', 'jadwalSaya');
    Route::get('/riwayat', 'riwayatPasien');
    Route::get('/referensi', 'referensi');
    Route::get('/periksa/{id}', 'periksa');
    Route::post('/periksa/{id}', 'simpanPeriksa');
    Route::get('/resep/{id}', 'resep');
    Route::post('/resep/{id}', 'simpanResep');
    Route::post('/resep/{id}/hapus/{idDetail}', 'hapusResep');
    Route::get('/rekam-medis/{idPasien}', 'rekamMedis');
});
Route::middleware(['auth', Peran::class . ':kasir'])->prefix('kasir')->controller(KasirController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/hitung/{kid}', 'buatTagihan');
    Route::get('/tagihan/{id}', 'tagihan');
    Route::get('/tagihan/{id}/kwitansi', 'kwitansi');
    Route::post('/tagihan/{id}/tunai', 'tunai');
    Route::post('/tagihan/{id}/klaim', 'klaim');
    Route::post('/tagihan/{id}/hitung-ulang', 'hitungUlang');
    Route::post('/tagihan/{id}/tutup', 'tutup');
    Route::get('/resep', 'resep');
    Route::post('/resep/tebus/{idDetail}', 'tebus');
    Route::get('/stok', 'stok');
    Route::post('/stok', 'tambahStok');
    Route::get('/klaim', 'klaimList');
    Route::get('/pendapatan', 'pendapatan');
});
