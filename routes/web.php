<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HubungiController;

// Halaman utama
Route::get('/', fn() => view('home'))->name('home');
Route::get('/tentangkami', fn() => view('tentangkami'))->name('tentangkami');
Route::get('/layanankami', fn() => view('layanan'))->name('layanankami');
Route::get('/artikel', fn() => view('artikel'))->name('artikel');

// ===============================
// 🔹 HALAMAN HUBUNGI
// ===============================
Route::get('/hubungi', fn() => view('hubungi'))->name('hubungi');

// 🔹 PROSES KIRIM PESAN
// (sementara cuma simulasi aja)
Route::post('/hubungi/kirim', function (Request $request) {
    // nanti bisa diganti logic ke controller HubungiController
    return back()->with('success', 'Pesan berhasil dikirim (simulasi).');
})->name('hubungi.kirim');

Route::get('/artikel/beasiswa', function () {
    return view('artikel.beasiswa');
});
