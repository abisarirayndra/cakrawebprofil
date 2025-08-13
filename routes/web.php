<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\KalkulatorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [Controller::class, 'landing'])->name('welcome');
Route::get('/kontak', [Controller::class, 'kontak'])->name('kontak');
Route::get('/dokumentasi', [Controller::class, 'dokumentasi'])->name('dokumentasi');
Route::get('/alumni', [Controller::class, 'alumni'])->name('alumni');
Route::get('/info', [Controller::class, 'info'])->name('info');
Route::get('/artikel/{id}', [Controller::class, 'artikel'])->name('artikel');

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/log', [AuthController::class, 'login'])->name('log');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Kalkulator Test POLRI
Route::get('/kalkulator-hasil-test-polri-2022', [KalkulatorController::class, 'hasil_test_polri_2022'])->name('kalkulator-hasil-test-polri');

// Akademik
Route::get('/nilai-akademik-akpol', [KalkulatorController::class, 'nilai_akademik_akpol'])->name('nilai-akademik-akpol');
Route::post('/hitung-nilai-akademik-akpol', [KalkulatorController::class, 'hitung_nilai_akademik_akpol'])->name('hitung.nilai-akademik-akpol');

Route::get('/nilai-akademik-ptu', [KalkulatorController::class, 'nilai_akademik_ptu'])->name('nilai-akademik-ptu');
Route::post('/hitung-nilai-akademik-ptu', [KalkulatorController::class, 'hitung_nilai_akademik_ptu'])->name('hitung.nilai-akademik-ptu');

Route::get('/nilai-akademik-tamtama', [KalkulatorController::class, 'nilai_akademik_tamtama'])->name('nilai-akademik-tamtama');
Route::post('/hitung-nilai-akademik-tamtama', [KalkulatorController::class, 'hitung_nilai_akademik_tamtama'])->name('hitung.nilai-akademik-tamtama');

Route::get('/nilai-akademik-bakomsus', [KalkulatorController::class, 'nilai_akademik_bakomsus'])->name('nilai-akademik-bakomsus');
Route::post('/hitung-nilai-akademik-bakomsus', [KalkulatorController::class, 'hitung_nilai_akademik_bakomsus'])->name('hitung.nilai-akademik-bakomsus');

// MR2
Route::get('/nilai-mr2-akpol', [KalkulatorController::class, 'nilai_mr2_akpol'])->name('nilai-mr2-akpol');
Route::post('/hitung-nilai-mr2-akpol', [KalkulatorController::class, 'hitung_nilai_mr2_akpol'])->name('hitung.nilai-mr2-akpol');

Route::get('/nilai-mr2-ptu', [KalkulatorController::class, 'nilai_mr2_ptu'])->name('nilai-mr2-ptu');
Route::post('/hitung-nilai-mr2-ptu', [KalkulatorController::class, 'hitung_nilai_mr2_ptu'])->name('hitung.nilai-mr2-ptu');

Route::get('/nilai-mr2-tamtama', [KalkulatorController::class, 'nilai_mr2_tamtama'])->name('nilai-mr2-tamtama');
Route::post('/hitung-nilai-mr2-tamtama', [KalkulatorController::class, 'hitung_nilai_mr2_tamtama'])->name('hitung.nilai-mr2-tamtama');

// Nilai Akhir
Route::get('/nilai-akhir-akpol', [KalkulatorController::class, 'nilai_akhir_akpol'])->name('nilai-akhir-akpol');
Route::post('/hitung-nilai-akhir-akpol', [KalkulatorController::class, 'hitung_nilai_akhir_akpol'])->name('hitung.nilai-akhir-akpol');

Route::get('/nilai-akhir-ptu', [KalkulatorController::class, 'nilai_akhir_ptu'])->name('nilai-akhir-ptu');
Route::post('/hitung-nilai-akhir-ptu', [KalkulatorController::class, 'hitung_nilai_akhir_ptu'])->name('hitung.nilai-akhir-ptu');

Route::get('/nilai-akhir-tamtama', [KalkulatorController::class, 'nilai_akhir_tamtama'])->name('nilai-akhir-tamtama');
Route::post('/hitung-nilai-akhir-tamtama', [KalkulatorController::class, 'hitung_nilai_akhir_tamtama'])->name('hitung.nilai-akhir-tamtama');

Route::get('/nilai-akhir-bakomsus', [KalkulatorController::class, 'nilai_akhir_bakomsus'])->name('nilai-akhir-bakomsus');
Route::post('/hitung-nilai-akhir-bakomsus', [KalkulatorController::class, 'hitung_nilai_akhir_bakomsus'])->name('hitung.nilai-akhir-bakomsus');

// Jasmani
Route::get('/kalkulator-jasmani-polri', [KalkulatorController::class, 'jasmani_polri'])->name('kalkulator-jasmani-polri');
Route::post('/kalkulator-jasmani-polri/hitung', [KalkulatorController::class, 'hitung_jasmani_polri'])->name('hitung.kalkulator-jasmani-polri');

Route::get('/kalkulator-jasmani-tni', [KalkulatorController::class, 'jasmani_tni'])->name('kalkulator-jasmani-tni');
Route::post('/hitung-tni', [KalkulatorController::class, 'hitungTni'])->name('hitung-tni');


Route::middleware(['auth', 'admin-role'])->prefix('admin')->group(function () {
    // Slider
    Route::get('slider', [KontenController::class, 'slider'])->name('admin.slider');
    Route::get('tambahslider', [KontenController::class, 'tambahSlider'])->name('admin.tambahslider');
    Route::post('upslider', [KontenController::class, 'upSlider'])->name('admin.upslider');
    Route::get('editslider/{id}', [KontenController::class, 'editSlider'])->name('admin.editslider');
    Route::post('updateslider/{id}', [KontenController::class, 'updateSlider'])->name('admin.updateslider');
    Route::get('hapusslider/{id}', [KontenController::class, 'destroySlider'])->name('admin.hapusslider');

    // Deskripsi
    Route::get('deskripsi', [KontenController::class, 'deskripsi'])->name('admin.deskripsi');
    Route::get('tambahdeskripsi', [KontenController::class, 'tambahDeskripsi'])->name('admin.tambahdeskripsi');
    Route::post('updeskripsi', [KontenController::class, 'upDeskripsi'])->name('admin.updeskripsi');
    Route::get('editdeskripsi/{id}', [KontenController::class, 'editDeskripsi'])->name('admin.editdeskripsi');
    Route::post('updatedeskripsi/{id}', [KontenController::class, 'updateDeskripsi'])->name('admin.updatedeskripsi');
    Route::get('hapusdeskripsi/{id}', [KontenController::class, 'destroyDeskripsi'])->name('admin.hapusdeskripsi');

    // Dokumentasi
    Route::get('dokumentasi', [KontenController::class, 'dokumentasi'])->name('admin.dokumentasi');
    Route::get('tambahdokumentasi', [KontenController::class, 'tambahDokumentasi'])->name('admin.tambahdokumentasi');
    Route::post('updokumentasi', [KontenController::class, 'upDokumentasi'])->name('admin.updokumentasi');
    Route::get('editdokumentasi/{id}', [KontenController::class, 'editDokumentasi'])->name('admin.editdokumentasi');
    Route::post('updatedokumentasi/{id}', [KontenController::class, 'updateDokumentasi'])->name('admin.updatedokumentasi');
    Route::get('hapusdokumentasi/{id}', [KontenController::class, 'destroyDokumentasi'])->name('admin.hapusdokumentasi');

    // Alumni
    Route::get('alumni', [KontenController::class, 'alumni'])->name('admin.alumni');
    Route::get('tambahalumni', [KontenController::class, 'tambahAlumni'])->name('admin.tambahalumni');
    Route::post('upalumni', [KontenController::class, 'upAlumni'])->name('admin.upalumni');
    Route::get('editalumni/{id}', [KontenController::class, 'editAlumni'])->name('admin.editalumni');
    Route::post('updatealumni/{id}', [KontenController::class, 'updateAlumni'])->name('admin.updatealumni');
    Route::get('hapusalumni/{id}', [KontenController::class, 'destroyAlumni'])->name('admin.hapusalumni');

    // Info
    Route::get('info', [KontenController::class, 'info'])->name('admin.info');
    Route::get('tambahinfo', [KontenController::class, 'tambahInfo'])->name('admin.tambahinfo');
    Route::post('upinfo', [KontenController::class, 'upInfo'])->name('admin.upinfo');
    Route::get('editinfo/{id}', [KontenController::class, 'editInfo'])->name('admin.editinfo');
    Route::post('updateinfo/{id}', [KontenController::class, 'updateInfo'])->name('admin.updateinfo');
    Route::get('hapusinfo/{id}', [KontenController::class, 'destroyInfo'])->name('admin.hapusinfo');
});