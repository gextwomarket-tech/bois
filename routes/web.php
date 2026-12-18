<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Admin\CurrencyController as AdminCurrencyController;
use App\Http\Controllers\Admin\LanguageController as AdminLanguageController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\PaymentMethodController as AdminPaymentMethodController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\TranslationController as AdminTranslationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PreferencesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Preferences (langue, devise) & médias
Route::get('/langue/{code}', [PreferencesController::class, 'locale'])->name('locale.switch');
Route::get('/devise/{code}', [PreferencesController::class, 'currency'])->name('currency.switch');
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media');

// Storefront
Route::get('/',[HomeController::class, 'index'])->name('home');

Route::view('/mentions-legales', 'legal')->name('legal');
Route::view('/conditions-generales', 'terms')->name('terms');
Route::get('/offres', [LandingController::class, 'index'])->name('landing');
route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produits/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/commande', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/commande', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/commande/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

Route::get('/paiement/fedapay/{order}', [PaymentController::class, 'start'])->name('payment.fedapay.start');
Route::get('/paiement/fedapay/{order}/retour', [PaymentController::class, 'back'])->name('payment.fedapay.return');
Route::post('/webhooks/fedapay', [PaymentController::class, 'webhook'])->name('payment.fedapay.webhook');

Route::get('/suivi-commande', [OrderTrackingController::class, 'index'])->name('tracking.index');
Route::post('/suivi-commande', [OrderTrackingController::class, 'find'])->name('tracking.find');

// Redirect after login based on role
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('customer.dashboard');
})->middleware('auth')->name('dashboard');

// Customer area
Route::middleware('auth')->prefix('mon-compte')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/commandes/{order}', [CustomerDashboardController::class, 'show'])->name('order.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin area
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('produits', AdminProductController::class)->parameters(['produits' => 'product'])->names('products')->except('show');
    Route::resource('categories', AdminCategoryController::class)->names('categories')->except('show');

    Route::get('/stock', [AdminStockController::class, 'index'])->name('stock.index');
    Route::post('/stock', [AdminStockController::class, 'store'])->name('stock.store');

    Route::get('/commandes', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/commandes/{order}', [AdminOrderController::class, 'updateStatus'])->name('orders.update');


    Route::get('/parametres/{group?}', [AdminSiteSettingController::class, 'edit'])->name('site.edit');
    Route::put('/parametres/{group}', [AdminSiteSettingController::class, 'update'])->name('site.update');

    Route::get('/medias', [AdminMediaController::class, 'index'])->name('media.index');
    Route::get('/medias/liste', [AdminMediaController::class, 'list'])->name('media.list');
    Route::post('/medias', [AdminMediaController::class, 'store'])->name('media.store');
    Route::post('/medias/lien', [AdminMediaController::class, 'storeEmbed'])->name('media.embed');
    Route::put('/medias/{media}', [AdminMediaController::class, 'update'])->name('media.update');
    Route::delete('/medias/{media}', [AdminMediaController::class, 'destroy'])->name('media.destroy');

    Route::get('/traductions', [AdminTranslationController::class, 'index'])->name('translations.index');
    Route::put('/traductions/{code}', [AdminTranslationController::class, 'update'])->name('translations.update');
    Route::post('/traductions/{code}/cle', [AdminTranslationController::class, 'store'])->name('translations.store');
    Route::delete('/traductions/{code}/cle', [AdminTranslationController::class, 'destroy'])->name('translations.destroy');
    Route::post('/traductions/{code}/restaurer', [AdminTranslationController::class, 'restore'])->name('translations.restore');

    Route::get('/langues', [AdminLanguageController::class, 'index'])->name('languages.index');
    Route::post('/langues', [AdminLanguageController::class, 'store'])->name('languages.store');
    Route::put('/langues/{language}', [AdminLanguageController::class, 'update'])->name('languages.update');
    Route::delete('/langues/{language}', [AdminLanguageController::class, 'destroy'])->name('languages.destroy');

    Route::get('/devises', [AdminCurrencyController::class, 'index'])->name('currencies.index');
    Route::post('/devises', [AdminCurrencyController::class, 'store'])->name('currencies.store');
    Route::post('/devises/taux', [AdminCurrencyController::class, 'refreshRates'])->name('currencies.refresh');
    Route::put('/devises/{currency}', [AdminCurrencyController::class, 'update'])->name('currencies.update');
    Route::delete('/devises/{currency}', [AdminCurrencyController::class, 'destroy'])->name('currencies.destroy');

    Route::resource('paiements', AdminPaymentMethodController::class)->parameters(['paiements' => 'paymentMethod'])->names('payment-methods')->except('show');
    Route::patch('/paiements/{paymentMethod}/toggle', [AdminPaymentMethodController::class, 'toggle'])->name('payment-methods.toggle');
});

require __DIR__.'/auth.php';
