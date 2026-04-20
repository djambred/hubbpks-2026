<?php

use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Illuminate\Support\Facades\Response;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/*
/ END
*/
// Hub public-facing routes
Route::get('/', fn () => view('hub.home'))->name('hub.home');
Route::get('/kegiatanutama', fn () => view('hub.kegiatanutama'))->name('hub.kegiatanutama');
Route::get('/capaian', fn () => view('hub.capaian'))->name('hub.capaian');
Route::get('/stat/investasi', fn () => view('hub.stat.investasi'))->name('hub.stat.investasi');
Route::get('/stat/jasa-pelabuhan', fn () => view('hub.stat.jasa-pelabuhan'))->name('hub.stat.jasa-pelabuhan');
Route::get('/stat/jasa-aset', fn () => view('hub.stat.jasa-aset'))->name('hub.stat.jasa-aset');
Route::get('/investasi', fn () => view('hub.investasi'))->name('hub.investasi');
Route::get('/perizinan', fn () => view('hub.perizinan'))->name('hub.perizinan');
