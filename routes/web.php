<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiEkskulController;
use App\Http\Controllers\JadwalEkskulController;
use App\Http\Controllers\EkskulController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JurusanController;
use App\Exports\NilaiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\DashboardController;
Route::resource('jadwal-ekskul', JadwalEkskulController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/', [AuthController::class, 'showSignIn'])->name('login');
Route::post('/sign-in', [AuthController::class, 'signIn'])->name('sign.in.post');

Route::get('/sign-up', [AuthController::class, 'showSignUp'])->name('register');
Route::post('/sign-up', [AuthController::class, 'signUp'])->name('sign.up.post');
Route::resource('jurusan', JurusanController::class);
Route::post('/sign-out', [AuthController::class, 'signOut'])->name('logout');
Route::get('/registrasi-ekskul', [RegistrasiEkskulController::class, 'index'])->name('registrasi-ekskul.index');
Route::post('/registrasi-ekskul', [RegistrasiEkskulController::class, 'store'])->name('registrasi-ekskul.store');
Route::resource('ekskul', EkskulController::class);
Route::resource('kelas', KelasController::class);
use App\Http\Controllers\AbsensiController;
Route::resource('absensi', AbsensiController::class);
use App\Http\Controllers\NilaiController;
Route::get('nilai/export-excel', [App\Http\Controllers\NilaiController::class, 'exportExcel'])->name('nilai.export.excel');
Route::get('nilai/export-pdf', [App\Http\Controllers\NilaiController::class, 'exportPdf'])->name('nilai.export.pdf');
Route::resource('nilai', NilaiController::class);
Route::get('/registrasi-ekskul/konfirmasi', [RegistrasiEkskulController::class, 'konfirmasi'])
->name('registrasi-ekskul.konfirmasi');
Route::post('/registrasi-ekskul/{id}/terima', [RegistrasiEkskulController::class, 'terima'])
->name('registrasi-ekskul.terima');
Route::post('/registrasi-ekskul/{id}/tolak', [RegistrasiEkskulController::class, 'tolak'])
->name('registrasi-ekskul.tolak');
Route::resource('registrasi-ekskul', RegistrasiEkskulController::class);
use App\Http\Controllers\GuruController;
Route::resource('guru', GuruController::class);
use App\Http\Controllers\SiswaController;
Route::resource('siswa', SiswaController::class);
use App\Http\Controllers\RombelController;
Route::resource('rombel', RombelController::class);
