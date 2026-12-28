<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HourController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TextController;
use App\Http\Controllers\UserPermissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;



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

Route::get('/api/designs', [DesignController::class, 'getDesigns']);
Route::get('/design/{slug}', [DesignController::class, 'show'])->name('design.show');
Route::get('/checkout/{slug}', [CheckoutController::class, 'index'])->name('checkout');


Route::post('/order/store', [CheckoutController::class, 'initiate'])->name('order.initiate');
Route::post('/order/success', [CheckoutController::class, 'success'])->name('order.success');
Route::post('/order/fail', [CheckoutController::class, 'fail'])->name('order.fail');
Route::post('/order/cancel', [CheckoutController::class, 'cancel'])->name('order.cancel');

Route::view('/about', 'home.about');

// Contact Page View Route
Route::get('/contact', [ContactController::class, 'show'])->name('contact');

// Contact Form Submit Route (এটি মিসিং থাকার কারণেই Error আসছে)
Route::post('/contact-send', [ContactController::class, 'send'])->name('contact.send');

Route::view('/terms-of-service', 'home.terms');
Route::view('/privacy-policy', 'home.privacy');






Route::get('material-take-off', [HomeController::class, 'materialTakeoff'])->name('materialTakeoff');
Route::get('/price-quote', [HomeController::class, 'priceQuote'])->name('priceQuote');

Route::get('/single-blog/{slug}', [HomeController::class, 'blogshow'])->name('single-blog');



Route::get('/dashboard', function () {
    return view('admin.dashboard');
    // return view('index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('newform', [BasicController::class, 'newform']);
    Route::get('datatables', [BasicController::class, 'datatables']);

    Route::resource('service', ServicesController::class);
    Route::resource('hero', HeroController::class);
    Route::resource('requirement', RequirementController::class);
    Route::resource('faq', FaqController::class);
    Route::resource('pricing', PricingController::class);
    Route::resource('hours', HourController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('reviews', ReviewController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('designs', DesignController::class);

    Route::get('/blockload', [PricingController::class, 'blockload'])->name('blockload');

    Route::get('/blockload/requirement', [RequirementController::class, 'requirement'])->name('blockload.requirement');


    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    Route::get('/payments/{id}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{id}/update-status', [PaymentController::class, 'updateStatus'])->name('payments.updateStatus');

    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings/{setting}', [SettingController::class, 'update'])->name('settings.update');

    Route::get('profile', [SettingController::class, 'profile'])->name('settings.profile');
    Route::put('profile', [SettingController::class, 'updateprofile'])->name('settings.updateprofile');

    Route::post('/service/toggle-status', [ServicesController::class, 'toggleStatus'])
        ->name('service.toggleStatus');

    Route::post('/dashboard/toggle-service', [SettingController::class, 'toggleService'])
        ->name('dashboard.toggle.service');

        Route::get('homepagetext',[TextController::class,'homepage'])->name('homepage');
        Route::get('pagetext/faq',[TextController::class,'faqpagetext'])->name('faq.homepage');
        Route::post('updatehomepage/{id}',[TextController::class,'updatehomepage'])->name('homepage.update');

        Route::resource('pages', PageController::class);


        Route::get('price-quotepage',[TextController::class,'pricepage'])->name('pricepage');
        Route::post('update-pricepage/{id}',[TextController::class,'updatepricepage'])->name('pricepage.update');
});



Route::post('/payment/initiate', [PaymentController::class, 'initiate'])->name('payment.initiate');
Route::post('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::post('/payment/fail', [PaymentController::class, 'fail'])->name('payment.fail');
Route::post('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

require __DIR__ . '/auth.php';
