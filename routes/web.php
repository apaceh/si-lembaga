<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataLembagaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


Route::group(['prefix' => 'data-lembaga'], function () {
    Route::get('/', [DataLembagaController::class, 'index'])->name('data-lembaga');
    Route::post('/datatable-lembaga', [DataLembagaController::class, 'datatable'])->name('datatable-lembaga');
    Route::get('load-tambah-lembaga', [DataLembagaController::class, 'load_tambah_lembaga'])->name('load-tambah-lembaga');
    Route::post('proses-tambah-lembaga', [DataLembagaController::class, 'proses_tambah_lembaga'])->name('proses-tambah-lembaga');
    Route::get('load-edit-lembaga/{lembaga_id}', [DataLembagaController::class, 'load_edit_lembaga'])->name('load-edit-lembaga');
    Route::post('proses-update-lembaga', [DataLembagaController::class, 'proses_update_lembaga'])->name('proses-update-lembaga');
    Route::post('delete-lembaga', [DataLembagaController::class, 'delete_lembaga'])->name('delete-lembaga');
});
