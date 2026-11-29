<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\CommerceController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/photo-credits', [SiteController::class, 'photoCredits'])->name('photo-credits');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'sendContact'])->middleware('throttle:5,1,contact:')->name('contact.submit');
foreach (['privacy' => 'privacy-policy', 'terms' => 'terms', 'returns' => 'return-policy', 'shipping' => 'shipping-policy'] as $name => $path) {
    Route::get('/'.$path, [SiteController::class, 'policy'])->name($name);
}
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->middleware('throttle:90,1')->name('sitemap');
Route::get('/catalogue-feed.csv', [SiteController::class, 'feed'])->middleware('throttle:90,1')->name('feed');

foreach (['shop', 'search', 'offers'] as $page) {
    Route::get('/'.$page, [CatalogueController::class, 'index'])->middleware('throttle:90,1')->name($page);
}
foreach (['cars', 'brands', 'categories'] as $page) {
    Route::get('/'.$page, [CatalogueController::class, 'taxonomy'])->name($page);
}
Route::get('/cars/{make}', [CatalogueController::class, 'make'])->name('car.make');
Route::get('/cars/{make}/{model}', [CatalogueController::class, 'model'])->middleware('throttle:90,1')->name('car.model');
Route::get('/brands/{slug}', [CatalogueController::class, 'brand'])->middleware('throttle:90,1')->name('brand');
Route::get('/categories/{slug}', [CatalogueController::class, 'category'])->middleware('throttle:90,1')->name('category');
Route::get('/products/{slug}', [CatalogueController::class, 'product'])->name('product');

Route::get('/workshop', [WorkshopController::class, 'index'])->name('workshop');
Route::get('/workshop/services', [WorkshopController::class, 'serviceList'])->name('services');
Route::get('/workshop/services/{slug}', [WorkshopController::class, 'service'])->name('service');
Route::get('/workshop/projects', [WorkshopController::class, 'projects'])->name('projects');
foreach (['booking', 'quote'] as $form) {
    Route::get('/workshop/'.$form, [WorkshopController::class, 'form'])->name($form);
    Route::post('/workshop/'.$form, [WorkshopController::class, 'submit'])->middleware('throttle:8,1,workshop:')->name($form.'.submit');
}
Route::get('/workshop/enquiry-attachment/{attachment}', [WorkshopController::class, 'attachment'])
    ->middleware('auth:admin')->whereNumber('attachment')->name('attachment');

Route::middleware('guest')->group(function () {
    foreach (['login', 'register', 'forgot-password'] as $path) {
        Route::get('/'.$path, [AccountController::class, 'form'])->name($path);
    }
    Route::get('/reset-password/{token}', [AccountController::class, 'form'])->name('password.reset');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:login')->block(10, 6)->name('login.submit');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:5,1,register:')->block(10, 6)->name('register.submit');
    Route::post('/forgot-password', [AccountController::class, 'sendReset'])->middleware('throttle:5,1,password-email:')->name('password.email');
    Route::post('/reset-password', [AccountController::class, 'reset'])->middleware('throttle:8,1,password-reset:')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    Route::get('/account', [AccountController::class, 'account'])->name('account');
    Route::patch('/account', [AccountController::class, 'update'])->middleware('throttle:10,1,account:')->name('account.update');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{reference}', [AccountController::class, 'order'])->name('account.order');
    Route::get('/account/vehicles', [AccountController::class, 'vehicles'])->name('account.vehicles');
    Route::post('/account/vehicles', [AccountController::class, 'saveVehicle'])->middleware('throttle:30,1,account-write:')->name('account.vehicle.save');
    Route::delete('/account/vehicles/{id}', [AccountController::class, 'deleteVehicle'])->whereNumber('id')->name('account.vehicle.delete');
    Route::get('/account/addresses', [AccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses', [AccountController::class, 'saveAddress'])->middleware('throttle:30,1,account-write:')->name('account.address.save');
    Route::patch('/account/addresses/{id}', [AccountController::class, 'saveAddress'])->middleware('throttle:30,1,account-write:')->whereNumber('id')->name('account.address.update');
    Route::delete('/account/addresses/{id}', [AccountController::class, 'deleteAddress'])->whereNumber('id')->name('account.address.delete');
    Route::post('/wishlist/{product}', [CommerceController::class, 'wish'])->middleware('throttle:30,1,account-write:')->whereNumber('product')->name('wishlist.add');
    Route::delete('/wishlist/{product}', [CommerceController::class, 'unwish'])->middleware('throttle:30,1,account-write:')->whereNumber('product')->name('wishlist.remove');
});

Route::get('/wishlist', [CommerceController::class, 'wishlist'])->name('wishlist');
Route::get('/cart', [CommerceController::class, 'cart'])->name('cart');
Route::post('/cart/{product}', [CommerceController::class, 'add'])->middleware('throttle:60,1')->whereNumber('product')->block(10, 6)->name('cart.add');
Route::patch('/cart/{product}', [CommerceController::class, 'update'])->middleware('throttle:60,1')->whereNumber('product')->block(10, 6)->name('cart.update');
Route::delete('/cart/{product}', [CommerceController::class, 'remove'])->middleware('throttle:60,1')->whereNumber('product')->block(10, 6)->name('cart.remove');
Route::get('/checkout', [CommerceController::class, 'checkout'])->block(10, 6)->name('checkout');
Route::post('/checkout', [CommerceController::class, 'place'])->middleware('throttle:8,1,checkout:')->block(10, 6)->name('checkout.place');
Route::get('/checkout/receipt/{reference}', [CommerceController::class, 'receipt'])->name('checkout.receipt');
Route::get('/track-order', [CommerceController::class, 'track'])->name('track');
Route::post('/track-order', [CommerceController::class, 'track'])->middleware('throttle:5,1,tracking:')->name('track.lookup');

Route::prefix('api/v1')->name('api.')->middleware('throttle:90,1')->group(function () {
    Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])->group(function () {
        Route::get('/products', [CatalogueController::class, 'api'])->name('products');
        Route::get('/search', [CatalogueController::class, 'api'])->name('search');
        Route::get('/search/suggestions', [CatalogueController::class, 'suggestions'])->name('suggestions');
        Route::get('/catalog/facets', [CatalogueController::class, 'api'])->name('facets');
        Route::get('/vehicles/{level}', [CatalogueController::class, 'choices'])->whereIn('level', ['makes', 'models', 'generations', 'variants'])->name('vehicles');
        Route::get('/{level}', [CatalogueController::class, 'taxonomyApi'])->whereIn('level', ['categories', 'brands'])->name('taxonomy');
    });
    Route::get('/forms/{purpose}', [SiteController::class, 'formKey'])->whereIn('purpose', ['booking', 'quote', 'checkout'])->name('form');
    Route::post('/workshop/bookings', [WorkshopController::class, 'submit'])->middleware('throttle:8,1,workshop:')->name('bookings');
    Route::post('/workshop/quotations', [WorkshopController::class, 'submit'])->middleware('throttle:8,1,workshop:')->name('quotations');
    Route::get('/cart', [CommerceController::class, 'cart'])->name('cart');
    Route::post('/cart/{product}', [CommerceController::class, 'add'])->whereNumber('product')->block(10, 6)->name('cart.add');
    Route::patch('/cart/{product}', [CommerceController::class, 'update'])->whereNumber('product')->block(10, 6)->name('cart.update');
    Route::delete('/cart/{product}', [CommerceController::class, 'remove'])->whereNumber('product')->block(10, 6)->name('cart.remove');
    Route::post('/checkout', [CommerceController::class, 'place'])->middleware('throttle:8,1,checkout:')->block(10, 6)->name('checkout');
});
