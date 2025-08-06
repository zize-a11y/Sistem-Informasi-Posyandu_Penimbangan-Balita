<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\PenimbanganController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class,'index']);

Route::resource('/balita' ,BalitaController::class);
Route::resource('/orangtua' ,OrangTuaController::class);
Route::resource('/penimbangan' ,PenimbanganController::class);
Route::resource('/keuangan' ,KeuanganController::class);

Route::delete('/penimbangan/{id}', [PenimbanganController::class, 'destroy'])->name('penimbangan.destroy');
Route::get('/filter/periodeTimbang',[PenimbanganController::class,'periodeTimbang']);

Route::get('/kasmasuk',[KeuanganController::class,'kasmasuk']);
Route::get('/kaskeluar',[KeuanganController::class,'kaskeluar']);
Route::get('/filter/periode',[KeuanganController::class,'periode']);
Route::get('/filter/periodeKasMasuk',[KeuanganController::class,'periodeKasMasuk']);
Route::get('/filter/periodeKasKeluar',[KeuanganController::class,'periodeKasKeluar']);

Route::get('/filter/cetakpdfmasuk' ,[KeuanganController::class,'pdfMasuk']);
Route::get('/filter/cetakpdfkeluar' ,[KeuanganController::class,'pdfKeluar']);
Route::get('/filter/cetakpdfrekap' ,[KeuanganController::class,'pdfRekap']);
Route::get('/cetakrekap' ,[KeuanganController::class,'cetakRekap']);

Route::resource('/blog' ,BlogController::class);
Route::resource('/akun' ,AkunController::class);


use App\Http\Controllers\Auth\ForgotPasswordController;

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');


Route::get('/profile/edit', function () {
    return 'Halaman edit profil belum tersedia.';
})->name('profile.edit');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');