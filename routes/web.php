<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterItemsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::get('/', function () { return view('/auth/login'); });
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::middleware('auth')->group(function () {
    Route::get('/master-items', [MasterItemsController::class, 'index'])->name('master-items.index');
    Route::get('/master-items/search', [MasterItemsController::class, 'search'])->name('masteritems.search');
    Route::get('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formView'])->name('master-items.form');
    Route::post('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formSubmit'])->name('master-items.submit');
    Route::get('/master-items/view/{kode}', [MasterItemsController::class, 'singleView'])->name('master-items.view');
    Route::delete('/master-items/{id}', [MasterItemsController::class, 'delete'])->name('master-items.delete');
    Route::get('/master-items/update-random-data', [MasterItemsController::class, 'updateRandomData'])->name('master-items.random');
    Route::get('/master-items/pdf/{jenis}', [MasterItemsController::class, 'downloadPdf'])->name('master-items.pdf');
    Route::get('/master-items/excel', [MasterItemsController::class, 'downloadExcel'])->name('master-items.excel');
});