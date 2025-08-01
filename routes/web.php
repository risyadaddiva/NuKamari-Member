<?php

use App\Http\Controllers\SesiController;
use App\Http\Controllers\MemberController;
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

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.process');


Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

    // Route untuk halaman register member
Route::get('/member/register', [MemberController::class, 'showRegisterForm'])->name('member.register');
// Route untuk proses pendaftaran member
Route::post('/member/store', [MemberController::class, 'store'])->name('member.store');

Route::post('/store',[SesiController::class, 'store'])->name('store');

Route::get('/member/list', [MemberController::class, 'index'])->name('member.list');
Route::get('/member/{id}/edit', [MemberController::class, 'edit'])->name('member.edit');
Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');
Route::post('/member/{id}/reset-sesi', [MemberController::class, 'resetSesi'])->name('member.resetSesi');
Route::post('/member/{id}/send-barcode', [MemberController::class, 'sendBarcode'])->name('member.sendBarcode');
});