<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataFakultasController;
use App\Http\Controllers\DataProdiController;
use App\Http\Controllers\DatamahasiswaController;
use App\Http\Controllers\DatadosenController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [DashboardController::class, 'index']);

Route::get('/create', [DashboardController::class, 'create']);

//data fakultas
Route::get('/datafakultas', [DataFakultasController::class, 'index'])->name('datafakultas.index');
Route::get('/datafakultas/createfakultas', [DataFakultasController::class, 'create'])->name('datafakultas.create');
Route::post('/datafakultas', [DataFakultasController::class, 'store'])->name('datafakultas.store');
Route::get('/datafakultas/edit', [DataFakultasController::class, 'editIndex'])->name('datafakultas.edit.index');
Route::get('/datafakultas/{id}/edit', [DataFakultasController::class, 'edit'])->name('datafakultas.edit');
Route::put('/datafakultas/{id}', [DataFakultasController::class, 'update'])->name('datafakultas.update');
Route::delete('/datafakultas/{id}', [DataFakultasController::class, 'destroy'])->name('datafakultas.destroy');

//data prodi
Route::get('/dataprodi', [DataProdiController::class, 'index'])->name('dataprodi.index');
Route::get('/dataprodi/createprodi', [DataProdiController::class, 'create'])->name('dataprodi.create');
Route::post('/dataprodi', [DataProdiController::class, 'store'])->name('dataprodi.store');

// Tambahkan route baru untuk edit dan hapus
Route::get('/dataprodi/edit', [DataProdiController::class, 'editIndex'])->name('dataprodi.edit.index');
Route::get('/dataprodi/{id}/edit', [DataProdiController::class, 'edit'])->name('dataprodi.edit');
Route::put('/dataprodi/{id}', [DataProdiController::class, 'update'])->name('dataprodi.update');
Route::delete('/dataprodi/{id}', [DataProdiController::class, 'destroy'])->name('dataprodi.destroy');

//data dosen
// Route untuk Data Dosen
Route::get('/datadosen', [DatadosenController::class, 'index'])->name('datadosen.index');
Route::get('/datadosen/create', [DatadosenController::class, 'create'])->name('datadosen.create');
Route::post('/datadosen', [DatadosenController::class, 'store'])->name('datadosen.store');
Route::get('/datadosen/edit', [DataDosenController::class, 'editIndex'])->name('datadosen.edit.index');
Route::get('/datadosen/{id}/edit', [DataDosenController::class, 'edit'])->name('datadosen.edit');
Route::put('/datadosen/{id}', [DataDosenController::class, 'update'])->name('datadosen.update');
Route::delete('/datadosen/{id}', [DataDosenController::class, 'destroy'])->name('datadosen.destroy');
//data mahasiswa
Route::get('/datamahasiswa', [DatamahasiswaController::class, 'index'])->name('datamahasiswa.index') ;
Route::get('/datamahasiswa/createmahasiswa', [DatamahasiswaController::class, 'create'])->name('datamahasiswa.create') ;
Route::post('/datamahasiswa', [DatamahasiswaController::class, 'store'])->name('datamahasiswa.store') ;
Route::get('/datamahasiswa/edit', [DataMahasiswaController::class, 'editIndex'])->name('datamahasiswa.edit.index');
Route::get('/datamahasiswa/{id}/edit', [DataMahasiswaController::class, 'edit'])->name('datamahasiswa.edit');
Route::put('/datamahasiswa/{id}', [DataMahasiswaController::class, 'update'])->name('datamahasiswa.update');
Route::delete('/datamahasiswa/{id}', [DataMahasiswaController::class, 'destroy'])->name('datamahasiswa.destroy');