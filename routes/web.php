<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PegawaiController;



Route::get('/', function () {
    return view('welcome1');
});

Route::get('/welcome1', function () {
    return view('welcome1');
})->name('welcome1'); // Define the "welcome1" route

Route::get('/welcome2', function () {
    return view('welcome2');
})->name('welcome2'); // Define the "welcome2" route

Route::prefix('keuangan')->name('keuangan.')->group(function () {
    Route::get('/', [KeuanganController::class, 'index'])->name('index');
    Route::post('/mark-paid/{id}', [KeuanganController::class, 'markPaid'])->name('markPaid');
    Route::post('/mark-unpaid/{id}', [KeuanganController::class, 'markUnpaid'])->name('markUnpaid');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

        // Route statis harus duluan!
    Route::patch('/customers/{id}/ganti-pegawai', [CustomerController::class, 'gantiPegawai'])->name('customers.gantiPegawai');
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    Route::post('/customer/{id}/bayar', [CustomerController::class, 'bayar'])->name('customer.bayar');
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::get('/keuangan/detail/{id}', [KeuanganController::class, 'show'])->name('keuangan.detail');
    Route::post('/keuangan/{id}/paid', [KeuanganController::class, 'markPaid'])->name('keuangan.paid');
    Route::post('/keuangan/{id}/unpaid', [KeuanganController::class, 'markUnpaid'])->name('keuangan.unpaid');

    Route::get('/prioritas', [CustomerController::class, 'prioritasList'])->name('customers.prioritas');
    Route::get('/customers/{id}/showselesaidiambil', [CustomerController::class, 'showSelesaiDiambil'])->name('customers.showselesaidiambil');
    Route::post('/customers/{id}/antar', [CustomerController::class, 'markAntar'])->name('customers.markAntar');
    Route::patch('/customers/{id}/selesai-diambil', [CustomerController::class, 'markSelesaiDiambil'])->name('customers.selesaiDiambil');
    Route::get('/customers/diambil', [CustomerController::class, 'selesaiDiambilList'])->name('customers.selesaiDiambilList');
    Route::get('/customers/selesai-diantar/{id}', [CustomerController::class, 'showSelesai'])->name('customers.showselesai');
    Route::patch('/customers/{id}/selesai-diantar', [CustomerController::class, 'markSelesaiDiantar'])->name('customers.selesaiDiantar');
    Route::patch('/customers/{id}/batalkan-antar', [CustomerController::class, 'batalkanAntar'])->name('customers.batalkanAntar');
    Route::patch('/customers/{id}/batalkan-proses', [CustomerController::class, 'batalkanProses'])->name('customers.batalkanProses');
    Route::get('/customers/antar', [CustomerController::class, 'antarList'])->name('customers.antarList');
    Route::get('/customers/selesai-diantar', [CustomerController::class, 'selesaiDiantarList'])->name('customers.selesaiDiantarList');
    Route::get('/customers/selesai', [CustomerController::class, 'selesaiList'])->name('customers.selesaiList');
    Route::patch('/customers/{id}/antar', [CustomerController::class, 'markAntar'])->name('customers.antar');
    Route::get('/laundry/proses', [CustomerController::class, 'proses'])->name('customers.proses');
    Route::get('/laundry/selesai', [CustomerController::class, 'selesaiList'])->name('customers.selesaiList');
    Route::get('/laundry/antar', [CustomerController::class, 'antarList'])->name('customers.antarList');
    Route::get('/customers/proses', [CustomerController::class, 'proses'])->name('customers.proses');
    Route::get('/customers/selesai', [CustomerController::class, 'selesai'])->name('customers.selesai');
    Route::patch('/customers/{customer}/selesai', [CustomerController::class, 'markAsSelesai'])->name('customers.selesai');

    // Baru ini di bawah
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');



    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';
