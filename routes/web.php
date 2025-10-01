<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserPermissionController;
use Illuminate\Support\Facades\Route;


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

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('userlogin');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/manual-jds', [HomeController::class, 'manualJds'])->name('manual-jds');

Route::get('/manual-js', [HomeController::class, 'manualJs'])->name('manual-js');
Route::get('/radiant-design', [HomeController::class, 'radiantDesign'])->name('radiant-design');
Route::get('/rescheck', [HomeController::class, 'rescheck'])->name('rescheck');
Route::get('/plumbing-design', [HomeController::class, 'plumbingDesign'])->name('plumbing-design');
Route::get('/electrical', [HomeController::class, 'electrical'])->name('electrical');
Route::get('/architecture', [HomeController::class, 'architecture'])->name('architecture');
Route::get('material-take-off', [HomeController::class, 'materialTakeoff'])->name('materialTakeoff');
Route::get('/price-quote', [HomeController::class, 'priceQuote'])->name('priceQuote');



Route::get('/dashboard', function () {
    return view('admin.dashboard');
    // return view('index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('newform', [BasicController::class, 'newform']);
    Route::get('datatables', [BasicController::class, 'datatables']);
});

require __DIR__ . '/auth.php';
