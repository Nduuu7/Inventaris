<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ValidasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AuthController::class, 'showFormLogin'])->name('login');
Route::get('login', [AuthController::class, 'showFormLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showFormRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('/block',[AuthController::class, 'block'])->name('block');

Route::group(['middleware' => ['auth', 'ceklevel:1,2,3']], function () {

    Route::get('/home',[HomeController::class, 'index'])->name('home');

    //petugas
    Route::get('/petugas',[PetugasController::class, 'petugas'])->name('petugas');
    Route::get('/tambahpetugas',[PetugasController::class, 'tambahpetugas'])->name('tambahpetugas');
    Route::post('/simpanpetugas',[PetugasController::class, 'simpanpetugas'])->name('simpanpetugas');
    Route::get('/editpetugas/{id}',[PetugasController::class, 'editpetugas'])->name('editpetugas');
    Route::post('/updatepetugas',[PetugasController::class, 'updatepetugas'])->name('updatepetugas');
    Route::get('/hapuspetugas/{id}',[PetugasController::class, 'hapuspetugas'])->name('hapuspetugas');

    //Pegawai
    Route::get('/pegawai',[PegawaiController::class, 'pegawai'])->name('pegawai.pegawai');
    Route::post('/pegawai',[PegawaiController::class, 'simpanpegawai'])->name('pegawai.pegawai');
    Route::get('/editpegawai/{id_pegawai}',[PegawaiController::class, 'editpegawai'])->name('pegawai.editpegawai');
    Route::post('/updatepegawai',[PegawaiController::class, 'updatepegawai'])->name('pegawai.updatepegawai');
    Route::get('/hapuspegawai/{id_pegawai}',[PegawaiController::class, 'hapuspegawai'])->name('pegawai.hapuspetugas');

    //jenis
    Route::get('/jenis',[JenisBarangController::class, 'jenis'])->name('inventaris.jenis');
    Route::post('/jenis',[JenisBarangController::class, 'simpanjenis'])->name('inventaris.jenis');
    Route::get('/editjenis/{id_jenis}',[JenisBarangController::class, 'editjenis'])->name('inventaris.editjenis');
    Route::post('/updatejenis',[JenisBarangController::class, 'updatejenis'])->name('inventaris.updatejenis');
    Route::get('/hapusjenis/{id_jenis}',[JenisBarangController::class, 'hapusjenis'])->name('inventaris.hapusjenis');

    // ruang
    Route::get('/ruang',[RuangController::class, 'ruang'])->name('inventaris.ruang');
    Route::post('/ruang',[RuangController::class, 'simpanruang'])->name('inventaris.ruang');
    Route::get('/editruang/{id_ruang}',[RuangController::class, 'editruang'])->name('inventaris.editruang');
    Route::post('/updateruang',[RuangController::class, 'updateruang'])->name('inventaris.updateruang');
    Route::get('/hapusruang/{id_ruang}',[RuangController::class, 'hapusruang'])->name('inventaris.hapusruang');

    // inventaris
    Route::get('/inventaris',[InventarisController::class, 'inventaris'])->name('inventaris.inventaris');
    Route::get('/tambahinventaris',[InventarisController::class, 'tambahinventaris'])->name('inventaris.tambahinventaris');
    Route::post('/simpaninventaris',[InventarisController::class, 'simpaninventaris'])->name('simpaninventaris');
    Route::get('/editinventaris/{id_inventaris}',[InventarisController::class, 'editinventaris'])->name('inventaris.editinventaris');
    Route::post('/updateinventaris',[InventarisController::class, 'updateinventaris'])->name('inventaris.updateinventaris');
    Route::get('/hapusinventaris/{id_inventaris}',[InventarisController::class, 'hapusinventaris'])->name('inventaris.hapusinventaris');

    // peminjaman
    Route::get('/peminjaman',[PeminjamanController::class, 'peminjaman'])->name('peminjaman.peminjaman');
    Route::get('/tambahpeminjaman',[PeminjamanController::class, 'tambahpeminjaman'])->name('peminjaman.tambahpeminjaman');
    Route::post('/simpanpeminjaman',[PeminjamanController::class, 'simpanpeminjaman'])->name('simpanpeminjaman');
    Route::get('/editpeminjaman/{id_peminjaman}',[PeminjamanController::class, 'editpeminjaman'])->name('peminjaman.editpeinjaman');
    Route::get('/detail_pinjam/{id_peminjaman}',[PeminjamanController::class, 'detailpeminjaman'])->name('peminjaman.detail_pinjam');
    Route::post('/updatepeminjaman',[PeminjamanController::class, 'updatepeminjaman'])->name('peminjaman.updatepeminjaman');
    Route::get('/hapuspeminjaman/{id_peminjaman}',[PeminjamanController::class, 'hapuspeminjaman'])->name('hapuspeminjaman');

    //Validasi

    Route::get('/validasi',[PeminjamanController::class, 'validasi'])->name('peminjaman.validasi');
    Route::get('/editvalidasi/{id_status}',[PeminjamanController::class, 'editvalidasi'])->name('peminjaman.editvalidasi');
    Route::post('/updatevalidasi',[PeminjamanController::class, 'updatevalidasi'])->name('peminjaman.updatepeminjaman');
    Route::get('/editkembali/{id_status}',[PeminjamanController::class, 'kembalikan'])->name('peminjaman.editkembali');
    Route::post('/updatekembali',[PeminjamanController::class, 'updatekembali'])->name('peminjaman.updatepeminjaman');
    Route::post('/validasi',[PeminjamanController::class, 'updatevalidasi'])->name('peminjaman.updatevalidasi');
    Route::get('/pengembalian',[PeminjamanController::class, 'pengembalian'])->name('peminjaman.pengembalian');
    Route::get('/laporan',[PeminjamanController::class, 'generatelaporan'])->name('peminjaman.laporan');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});
