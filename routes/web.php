<?php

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
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FiliereController;


Route::get('/licence-classique', [FiliereController::class, 'ShowLicenceClassique'])->name('licence.classique');
Route::get('/master-classique', [FiliereController::class, 'ShowMasterClassique'])->name('master.classique');
Route::get('/doctorat-classique', [FiliereController::class, 'ShowDoctoratClassique'])->name('doctorat.classique');
Route::get('/detail/filieres/{id}', [FiliereController::class, 'showpublic'])->name('detail.classique');

Route::get('/detail/filieres-pro/{id}', [FiliereController::class, 'showDetailFilierPro'])->name('detail-filiere.pro');

Route::get('/licence-pro', [FiliereController::class, 'showLicencePro'])->name('licence.pro');
Route::get('/master-pro', [FiliereController::class, 'showMasterPro'])->name('master.pro');
Route::get('/doctorat-pro', [FiliereController::class, 'showDoctoratPro'])->name('doctorat.pro');



require __DIR__.'/web/front.php';

Route::group(['prefix' => 'admin'], function () {
    require __DIR__.'/web/dashboard.php';
});
