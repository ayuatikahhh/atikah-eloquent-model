<?php

use App\Http\Controllers\BukuBukuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/hello', [HelloController::class, 'index']);

Route::get('/buku', [BukuController::class, 'index']);

// Route::get('URL', [Controller::class, 'method'])->name('nama.route');

Route::get('/bukubuku', [BukuBukuController::class, 'index'])->name('bukubuku');
 // 'TereLiye', 'JamesClear', 'Stephen R. Covey', 'HenryManampiring', 'ImanUsman'

// Route::get('/bukubuku/5-terbaru', [BukuBukuController::class, 'limaTerbaru'])->name('bukubuku.limaTerbaru');
// Route::get('/bukubuku/byTereLiye', [BukuBukuController::class, "byTereLiye"])->name('bukubuku.byTereliye');
// Route::get('/bukubuku/byJamesClear', [BukuBukuController::class, "byJamesClear"])->name('bukubuku.byJamesClear');
// Route::get('/bukubuku/byStephen', [BukuBukuController::class, "byStephen"])->name('bukubuku.byStephen');
// Route::get('/bukubuku/byHenryManampiring', [BukuBukuController::class, "byHenryManampiring"])->name('bukubuku.byHenryManampiring');
// Route::get('/bukubuku/byImanUsman', [BukuBukuController::class, "byImanUsman"])->name('bukubuku.byImanUsman');

// // Route::get('/bukubuku/statistik', [BukuBukuController::class, 'statistik']);