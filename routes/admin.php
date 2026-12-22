<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BargainController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesignController;
use App\Http\Controllers\Admin\ExperienceLegacyController;
use App\Http\Controllers\Admin\HumanityController;
use App\Http\Controllers\Admin\IntelligenceController;
use App\Http\Controllers\Admin\PipelineController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoyaltyController;
use App\Http\Controllers\Admin\SupplyController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/categories', [ProductController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [ProductController::class, 'storeCategory'])->name('categories.store');
    Route::patch('/categories/{category}/status', [ProductController::class, 'updateCategoryStatus'])->name('categories.updateStatus');
    Route::delete('/categories/{category}', [ProductController::class, 'destroyCategory'])->name('categories.destroy');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/designs', [DesignController::class, 'index'])->name('designs.index');
    Route::patch('/designs/{design}/status', [DesignController::class, 'updateStatus'])->name('designs.updateStatus');

    Route::get('/humanity', [HumanityController::class, 'index'])->name('humanity.index');
    Route::get('/humanity/export', [HumanityController::class, 'export'])->name('humanity.export');
    Route::patch('/humanity/{impact}/status', [HumanityController::class, 'updateStatus'])->name('humanity.updateStatus');

    Route::get('/bargains', [BargainController::class, 'index'])->name('bargains.index');
    Route::patch('/bargains/{offer}', [BargainController::class, 'update'])->name('bargains.update');

    Route::get('/supply', [SupplyController::class, 'index'])->name('supply.index');
    Route::post('/supply/factories', [SupplyController::class, 'storeFactory'])->name('supply.factories.store');
    Route::delete('/supply/factories/{factory}', [SupplyController::class, 'destroyFactory'])->name('supply.factories.destroy');
    Route::post('/supply/materials', [SupplyController::class, 'storeMaterial'])->name('supply.materials.store');
    Route::patch('/supply/materials/{material}', [SupplyController::class, 'updateMaterial'])->name('supply.materials.update');
    Route::delete('/supply/materials/{material}', [SupplyController::class, 'destroyMaterial'])->name('supply.materials.destroy');
    Route::get('/intelligence', [IntelligenceController::class, 'index'])->name('intelligence.index');

    Route::get('/experience-legacy', [ExperienceLegacyController::class, 'index'])->name('experience-legacy.index');
    Route::post('/outlets', [ExperienceLegacyController::class, 'storeOutlet'])->name('outlets.store');
    Route::delete('/outlets/{outlet}', [ExperienceLegacyController::class, 'destroyOutlet'])->name('outlets.destroy');
    Route::post('/legacy-clearances', [ExperienceLegacyController::class, 'storeClearance'])->name('legacy-clearances.store');
    Route::patch('/legacy-clearances/{clearance}', [ExperienceLegacyController::class, 'updateClearance'])->name('legacy-clearances.update');
    Route::delete('/legacy-clearances/{clearance}', [ExperienceLegacyController::class, 'destroyClearance'])->name('legacy-clearances.destroy');

    Route::get('/royalties', [RoyaltyController::class, 'index'])->name('royalties.index');
    Route::post('/royalties', [RoyaltyController::class, 'store'])->name('royalties.store');
    Route::patch('/royalties/{agreement}', [RoyaltyController::class, 'update'])->name('royalties.update');

    Route::get('/pipeline', [PipelineController::class, 'index'])->name('pipeline.index');
    Route::post('/pipeline/{collection}/initialize', [PipelineController::class, 'initialize'])->name('pipeline.initialize');
    Route::patch('/pipeline/stages/{stage}', [PipelineController::class, 'updateStage'])->name('pipeline.updateStage');
});
