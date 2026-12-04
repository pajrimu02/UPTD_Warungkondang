<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PelayananController;
use App\Http\Controllers\Public\StokKuotaController;
use App\Http\Controllers\Public\InformasiController;
use App\Http\Controllers\Public\EdukasiController;
use App\Http\Controllers\Public\GaleriController;
use App\Http\Controllers\Public\FaqController;
use App\Http\Controllers\Public\KritikSaranController as PublicKritikSaranController;
use App\Http\Controllers\Public\UndanganController;

use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PoktanController;
use App\Http\Controllers\User\SuratSolarController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\User\KritikSaranUserController;
use App\Http\Controllers\User\SuratPengajuanController;
use App\Http\Controllers\User\SuratPupukController;

use App\Http\Controllers\Admin\SuratPengajuanController as AdminSuratPengajuanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SuratSolarController as AdminSuratSolarController;
use App\Http\Controllers\Admin\KritikSaranController as AdminKritikSaranController;
use App\Http\Controllers\Admin\PetaniController as AdminPetaniController;
use App\Http\Controllers\Admin\SuratPupukController as AdminSuratPupukController;
use App\Http\Controllers\Admin\PoktanController as AdminPoktanController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Admin\PetaniController;

use App\Http\Controllers\Ketua\DashboardController as KetuaDashboardController;
use App\Http\Controllers\Ketua\SuratController as KetuaSuratController;
use App\Http\Controllers\Ketua\ProfilKetuaController;

// PUBLIK
Route::get('/gabung/{kode}', [UndanganController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('poktan.undangan');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'tentangKami'])->name('tentang');

Route::prefix('informasi-publik')->name('infopublik.')->group(function () {
    Route::get('/pelayanan', [PelayananController::class, 'index'])->name('pelayanan');
    Route::get('/stok-kuota', [StokKuotaController::class, 'index'])->name('stokkuota');
    Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi');
    Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi');
    Route::get('/edukasi/{slug}', [EdukasiController::class, 'show'])->name('edukasi.show');
});

Route::get('/faq', [FaqController::class, 'index'])->name('faq');

Route::prefix('galeri')->name('galeri.')->group(function () {
    Route::get('/foto', [GaleriController::class, 'foto'])->name('foto');
    Route::get('/video', [GaleriController::class, 'video'])->name('video');
});

Route::get('/kritik-saran', [PublicKritikSaranController::class, 'index'])
    ->name('kritiksaran.publik');
Route::post('/kritik-saran', [PublicKritikSaranController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('kritiksaran.store');
Route::post('/kritik-saran/{kritikSaran}/balas', [PublicKritikSaranController::class, 'balas'])
    ->whereNumber('kritikSaran')
    ->middleware('auth')
    ->name('kritiksaran.balas');

Route::get('/hubungi-kami', [HomeController::class, 'hubungiKami'])->name('hubungi');

// USER
Route::middleware(['auth', 'role:user'])->prefix('dashboard')->name('user.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Poktan
    Route::get('/poktan', [PoktanController::class, 'index'])->name('poktan');
    Route::get('/poktan/ajukan', [PoktanController::class, 'create'])->name('poktan.create');
    Route::post('/poktan', [PoktanController::class, 'store'])->name('poktan.store');
    Route::get('/poktan/{poktan}/sk-resmi', [PoktanController::class, 'skResmi'])->whereNumber('poktan')->name('poktan.sk-resmi');
    Route::get('/poktan/gabung', [PoktanController::class, 'gabung'])->name('poktan.gabung');
    Route::post('/poktan/gabung', [PoktanController::class, 'gabungCek'])->middleware('throttle:10,1')->name('poktan.gabung.cek');
    Route::post('/poktan/gabung/konfirmasi', [PoktanController::class, 'gabungKonfirmasi'])->middleware('throttle:10,1')->name('poktan.gabung.konfirmasi');
    Route::post('/poktan/gabung/batal', [PoktanController::class, 'gabungBatal'])->name('poktan.gabung.batal');
    Route::get('/poktan/{poktan}/daftar-anggota', [PoktanController::class, 'daftarAnggota'])->whereNumber('poktan')->name('poktan.daftar-anggota');
    Route::get('/poktan/{poktan}', [PoktanController::class, 'show'])->whereNumber('poktan')->name('poktan.show');
    Route::get('/poktan/{poktan}/anggota', [PoktanController::class, 'anggota'])->whereNumber('poktan')->name('poktan.anggota');
    Route::post('/poktan/{poktan}/anggota', [PoktanController::class, 'anggotaStore'])->whereNumber('poktan')->name('poktan.anggota.store');
    Route::delete('/poktan/{poktan}/anggota/{anggota}', [PoktanController::class, 'anggotaDestroy'])->whereNumber(['poktan', 'anggota'])->name('poktan.anggota.destroy');
    Route::patch('/poktan/{poktan}/anggota/{anggota}/jabatan', [PoktanController::class, 'jabatan'])->whereNumber(['poktan', 'anggota'])->name('poktan.jabatan');
    Route::get('/poktan/{poktan}/anggota/{anggota}/berkas/{jenis}', [PoktanController::class, 'berkas'])->whereNumber(['poktan', 'anggota'])->name('poktan.berkas');
    Route::get('/poktan/{poktan}/isi', [PoktanController::class, 'isi'])->whereNumber('poktan')->name('poktan.isi');
    Route::put('/poktan/{poktan}/isi', [PoktanController::class, 'isiSimpan'])->whereNumber('poktan')->name('poktan.isi.simpan');
    Route::delete('/poktan/{poktan}/keluar', [PoktanController::class, 'keluar'])->whereNumber('poktan')->name('poktan.keluar');
    Route::post('/poktan/{poktan}/kode', [PoktanController::class, 'kodeBaru'])->whereNumber('poktan')->name('poktan.kode');
    Route::post('/poktan/{poktan}/selesai', [PoktanController::class, 'selesai'])->whereNumber('poktan')->name('poktan.selesai');
    Route::post('/poktan/{poktan}/perbaiki', [PoktanController::class, 'perbaiki'])->whereNumber('poktan')->name('poktan.perbaiki');

    // Surat
    Route::get('/surat-pengajuan', [SuratPengajuanController::class, 'index'])->name('surat-pengajuan.index');
    Route::resource('surat-solar', SuratSolarController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/surat-solar/{surat_solar}/resmi', [SuratSolarController::class, 'resmi'])->whereNumber('surat_solar')->name('surat-solar.resmi');
    Route::post('/surat-solar-cepat', [SuratSolarController::class, 'quickStore'])->name('surat-solar.quick-store');
    Route::resource('surat-pupuk', SuratPupukController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/surat-pupuk/{surat_pupuk}/resmi', [SuratPupukController::class, 'resmi'])->whereNumber('surat_pupuk')->name('surat-pupuk.resmi');

    // Profil & Kritik Saran
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/kritik-saran', [KritikSaranUserController::class, 'create'])->name('kritiksaran.create');
    Route::post('/kritik-saran', [KritikSaranUserController::class, 'store'])->name('kritiksaran.store');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/surat-pengajuan', [AdminSuratPengajuanController::class, 'index'])->name('surat-pengajuan.index');

    // Surat Solar
    Route::get('/surat-solar', [AdminSuratSolarController::class, 'index'])->name('surat-solar.index');
    Route::get('/surat-solar/{suratSolar}', [AdminSuratSolarController::class, 'show'])->whereNumber('suratSolar')->name('surat-solar.show');
    Route::get('/surat-solar/{suratSolar}/kelola', [AdminSuratSolarController::class, 'kelola'])->whereNumber('suratSolar')->name('surat-solar.kelola');
    Route::put('/surat-solar/{suratSolar}', [AdminSuratSolarController::class, 'update'])->whereNumber('suratSolar')->name('surat-solar.update');
    Route::get('/surat-solar/{suratSolar}/lembar-kerja', [AdminSuratSolarController::class, 'lembarKerja'])->whereNumber('suratSolar')->name('surat-solar.lembar-kerja');
    Route::post('/surat-solar/{suratSolar}/upload-surat', [AdminSuratSolarController::class, 'uploadSurat'])->whereNumber('suratSolar')->name('surat-solar.upload-surat');
    Route::post('/surat-solar/{suratSolar}/tahap', [AdminSuratSolarController::class, 'tahap'])->whereNumber('suratSolar')->name('surat-solar.tahap');
    Route::delete('/surat-solar/{suratSolar}', [AdminSuratSolarController::class, 'destroy'])->whereNumber('suratSolar')->name('surat-solar.destroy');

    // Surat Pupuk
    Route::get('/surat-pupuk', [AdminSuratPupukController::class, 'index'])->name('surat-pupuk.index');
    Route::get('/surat-pupuk/{suratPupuk}', [AdminSuratPupukController::class, 'show'])->whereNumber('suratPupuk')->name('surat-pupuk.show');
    Route::get('/surat-pupuk/{suratPupuk}/kelola', [AdminSuratPupukController::class, 'kelola'])->whereNumber('suratPupuk')->name('surat-pupuk.kelola');
    Route::put('/surat-pupuk/{suratPupuk}', [AdminSuratPupukController::class, 'update'])->whereNumber('suratPupuk')->name('surat-pupuk.update');
    Route::get('/surat-pupuk/{suratPupuk}/lembar-kerja', [AdminSuratPupukController::class, 'lembarKerja'])->whereNumber('suratPupuk')->name('surat-pupuk.lembar-kerja');
    Route::post('/surat-pupuk/{suratPupuk}/upload-surat', [AdminSuratPupukController::class, 'uploadSurat'])->whereNumber('suratPupuk')->name('surat-pupuk.upload-surat');
    Route::post('/surat-pupuk/{suratPupuk}/tahap', [AdminSuratPupukController::class, 'tahap'])->whereNumber('suratPupuk')->name('surat-pupuk.tahap');
    Route::get('/surat-pupuk/{suratPupuk}/surat', [AdminSuratPupukController::class, 'surat'])->whereNumber('suratPupuk')->name('surat-pupuk.surat');
    Route::delete('/surat-pupuk/{suratPupuk}', [AdminSuratPupukController::class, 'destroy'])->whereNumber('suratPupuk')->name('surat-pupuk.destroy');

    // Poktan
    Route::get('/poktan', [AdminPoktanController::class, 'index'])->name('poktan.index');
    Route::get('/poktan/{poktan}', [AdminPoktanController::class, 'show'])->whereNumber('poktan')->name('poktan.show');
    Route::get('/poktan/{poktan}/kelola', [AdminPoktanController::class, 'kelola'])->whereNumber('poktan')->name('poktan.kelola');
    Route::put('/poktan/{poktan}', [AdminPoktanController::class, 'update'])->whereNumber('poktan')->name('poktan.update');
    Route::delete('/poktan/{poktan}', [AdminPoktanController::class, 'destroy'])->whereNumber('poktan')->name('poktan.destroy');
    Route::post('/poktan/{poktan}/tahap', [AdminPoktanController::class, 'tahap'])->whereNumber('poktan')->name('poktan.tahap');
    Route::get('/poktan/{poktan}/sk-preview', [AdminPoktanController::class, 'skPreview'])->whereNumber('poktan')->name('poktan.sk-preview');
    Route::get('/poktan/{poktan}/anggota/{anggota}/berkas/{jenis}', [AdminPoktanController::class, 'berkas'])->whereNumber(['poktan', 'anggota'])->name('poktan.berkas');
    Route::post('/poktan/{poktan}/anggota', [AdminPoktanController::class, 'tambahAnggota'])->whereNumber('poktan')->name('poktan.anggota.store');
    Route::put('/poktan/{poktan}/anggota/{anggota}', [AdminPoktanController::class, 'updateAnggota'])->whereNumber(['poktan', 'anggota'])->name('poktan.anggota.update');
    Route::delete('/poktan/{poktan}/anggota/{anggota}', [AdminPoktanController::class, 'hapusAnggota'])->whereNumber(['poktan', 'anggota'])->name('poktan.anggota.destroy');

    // Petani
    Route::get('/petani', [AdminPetaniController::class, 'index'])->name('petani.index');
    Route::get('/petani/{user}/edit', [AdminPetaniController::class, 'edit'])->whereNumber('user')->name('petani.edit');
    Route::put('/petani/{user}', [AdminPetaniController::class, 'update'])->whereNumber('user')->name('petani.update');
    Route::post('/petani/{user}/status', [AdminPetaniController::class, 'ubahStatus'])->whereNumber('user')->name('petani.status');
    Route::get('/petani/{user}/reset-password', [AdminPetaniController::class, 'formResetPassword'])->whereNumber('user')->name('petani.reset-password.form');
    Route::post('/petani/{user}/reset-password', [AdminPetaniController::class, 'resetPassword'])->whereNumber('user')->name('petani.reset-password');

    // Kritik & Saran
    Route::get('/kritik-saran', [AdminKritikSaranController::class, 'index'])->name('kritiksaran.index');
    Route::get('/kritik-saran/{kritikSaran}', [AdminKritikSaranController::class, 'show'])->whereNumber('kritikSaran')->name('kritiksaran.show');
    Route::get('/kritik-saran/{kritikSaran}/kelola', [AdminKritikSaranController::class, 'kelola'])->whereNumber('kritikSaran')->name('kritiksaran.kelola');
    Route::put('/kritik-saran/{kritikSaran}', [AdminKritikSaranController::class, 'update'])->whereNumber('kritikSaran')->name('kritiksaran.update');
    Route::delete('/kritik-saran/{kritikSaran}', [AdminKritikSaranController::class, 'destroy'])->whereNumber('kritikSaran')->name('kritiksaran.destroy');


    //Profil Admin
    Route::get('/profil', [ProfilAdminController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ProfilAdminController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilAdminController::class, 'updatePassword'])->name('profil.password');
});

// KETUA (Sub Bag TU: Solar & Pupuk) & KEPALA UPTD (SK Poktan)
Route::middleware(['auth', 'role:ketua,kepala'])->prefix('ketua')->name('ketua.')->group(function () {
    Route::get('/', [KetuaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/surat', [KetuaSuratController::class, 'index'])->name('surat.index');
    Route::get('/rekap', [KetuaSuratController::class, 'rekap'])->name('rekap');
    Route::get('/surat/solar/{suratSolar}/cetak', [KetuaSuratController::class, 'cetakSolar'])->whereNumber('suratSolar')->name('surat.cetak-solar');
    Route::post('/surat/solar/{suratSolar}/upload', [KetuaSuratController::class, 'uploadSolar'])->whereNumber('suratSolar')->name('surat.upload-solar');
    Route::get('/surat/pupuk/{suratPupuk}/cetak', [KetuaSuratController::class, 'cetakPupuk'])->whereNumber('suratPupuk')->name('surat.cetak-pupuk');
    Route::post('/surat/pupuk/{suratPupuk}/upload', [KetuaSuratController::class, 'uploadPupuk'])->whereNumber('suratPupuk')->name('surat.upload-pupuk');
    Route::get('/surat/poktan/{poktan}/cetak', [KetuaSuratController::class, 'cetakPoktan'])->whereNumber('poktan')->name('surat.cetak-poktan');
    Route::post('/surat/poktan/{poktan}/upload', [KetuaSuratController::class, 'uploadPoktan'])->whereNumber('poktan')->name('surat.upload-poktan');
    Route::get('/surat/{jenis}/{id}/scan', [KetuaSuratController::class, 'scan'])
        ->whereIn('jenis', ['solar', 'pupuk', 'poktan'])->whereNumber('id')->name('surat.scan');
    Route::delete('/surat/{jenis}/{id}/scan', [KetuaSuratController::class, 'hapusScan'])
        ->whereIn('jenis', ['solar', 'pupuk', 'poktan'])->whereNumber('id')->name('surat.hapus-scan');
    // Profil Ketua / Kepala UPTD
    Route::get('/profil', [ProfilKetuaController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ProfilKetuaController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilKetuaController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilKetuaController::class, 'updatePassword'])->name('profil.password');
    Route::get('/rekap', [KetuaSuratController::class, 'rekap'])->name('rekap');
    Route::get('/rekap/cetak-pdf', [KetuaSuratController::class, 'cetakPdf'])->name('rekap.cetak-pdf');
});

require __DIR__.'/auth.php';