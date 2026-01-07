<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [PublicController::class, 'index']);
Route::get('/paket/{id}', [PublicController::class, 'show'])->name('paket.show');

Route::get('/login', [LoginAdminController::class, 'index'])->name('login');
Route::post('/login', [LoginAdminController::class, 'authenticate']);
Route::post('/logout', [LoginAdminController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
Route::get('/paket', [AdminController::class, 'index'])->name('admin.index');
Route::get('/paket/tambah', [AdminController::class, 'create'])->name('admin.create');
Route::post('/paket/simpan', [AdminController::class, 'store'])->name('admin.store');
Route::get('/paket/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
Route::put('/paket/update/{id}', [AdminController::class, 'update'])->name('admin.update');
Route::delete('/paket/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

});