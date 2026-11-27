<?php

use App\Http\Controllers\FactorController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\MaterialRateController;
use App\Http\Controllers\ProcessRateController;
use App\Http\Controllers\RealFactorValueController;
use App\Http\Controllers\CostEstimationSnapshotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})-> name('home');





Route::resource('materials', MaterialController::class);
Route::get('/parts/import', [PartController::class, 'importForm'])->name('parts.importForm');
Route::post('/parts/import', [PartController::class, 'importStore'])->name('parts.importStore');
Route::get('/parts/import/template', [PartController::class, 'downloadTemplate'])->name('parts.importTemplate');
Route::resource('parts', PartController::class);
Route::resource('processes', ProcessController::class);
Route::resource('process-rates', ProcessRateController::class)->only('create','store');
Route::resource('material-rates', MaterialRateController::class)->only('create','store');
Route::resource('factors', FactorController::class);
Route::resource('real-factor-values', RealFactorValueController::class);

Route::get('/cost-estimation-snapshots', [CostEstimationSnapshotController::class, 'index'])->name('cost-estimation-snapshots.index');
Route::post('/parts/{part}/cost-estimation-snapshots', [CostEstimationSnapshotController::class, 'store'])->name('cost-estimation-snapshots.store');
Route::get('/cost-estimation-snapshots/{costEstimationSnapshot}', [CostEstimationSnapshotController::class, 'show'])->name('cost-estimation-snapshots.show');



//api
Route::get('/parts/{part}/processes', [PartController::class, 'getProcesses']);