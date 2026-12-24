<?php

use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Customer\AuctionController;
use App\Http\Controllers\Customer\BargainController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CommunityController;
use App\Http\Controllers\Customer\CreatorController;
use App\Http\Controllers\Customer\CurrencyController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\ExchangeController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\HumanityWallController;
use App\Http\Controllers\Customer\PassportController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ShopController;
use App\Http\Controllers\Customer\StudioController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware([HandleInertiaRequests::class])->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/shop', [ShopController::class, 'index'])->name('shop');
    Route::get('/studio', [StudioController::class, 'index'])->name('studio');
    Route::get('/creators', [CreatorController::class, 'index'])->name('creators.index');
    Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');
    Route::get('/exchange', [ExchangeController::class, 'index'])->name('exchange.index');
    Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
    Route::get('/humanity-wall', [HumanityWallController::class, 'index'])->name('humanity.wall');
    Route::post('/currency', [CurrencyController::class, 'switch'])->name('currency.switch');
    Route::get('/passport/{qrCode}', [PassportController::class, 'show'])->name('passport.show');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.attempt');
        Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::post('/studio/submit', [StudioController::class, 'store'])->name('studio.store');
        Route::post('/creators/{design}/vote', [CreatorController::class, 'vote'])->name('creators.vote');
        Route::post('/auctions/{auction}/bid', [AuctionController::class, 'bid'])->name('auctions.bid');
        Route::post('/exchange', [ExchangeController::class, 'store'])->name('exchange.store');
        Route::post('/exchange/{listing}/purchase', [ExchangeController::class, 'purchase'])->name('exchange.purchase');
        Route::post('/community', [CommunityController::class, 'store'])->name('community.store');
        Route::post('/community/follow/{user}', [CommunityController::class, 'follow'])->name('community.follow');
        Route::post('/community/polls/{poll}/vote', [CommunityController::class, 'votePoll'])->name('community.polls.vote');
        Route::get('/products/{product}/bargain-options', [BargainController::class, 'options'])->name('bargain.options');
        Route::post('/products/{product}/bargain', [BargainController::class, 'store'])->name('bargain.store');
        Route::patch('/bargains/{offer}/reoffer', [BargainController::class, 'reoffer'])->name('bargain.reoffer');
        Route::post('/bargains/{offer}/accept-counter', [BargainController::class, 'acceptCounter'])->name('bargain.acceptCounter');
        Route::post('/bargains/{offer}/add-to-cart', [BargainController::class, 'addToCart'])->name('bargain.addToCart');
        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    });
});
