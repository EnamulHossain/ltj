<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BargainController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesignController;
use App\Http\Controllers\Admin\ExperienceLegacyController;
use App\Http\Controllers\Admin\HumanityController;
use App\Http\Controllers\Admin\IntelligenceController;
use App\Http\Controllers\Admin\PipelineController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\RoyaltyController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\StaffUserController;
use App\Http\Controllers\Admin\SupplyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/me', function (Request $request) {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'roles' => $user->getRoleNames()->values(),
            'permissions' => $user->getAllPermissions()->pluck('name')->values(),
        ]);
    })->name('me');

    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->middleware('permission:products.view')->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->middleware('permission:products.create')->name('products.store');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:products.delete')->name('products.destroy');

    Route::get('/categories', [ProductController::class, 'categories'])->middleware('permission:categories.view')->name('categories.index');
    Route::post('/categories', [ProductController::class, 'storeCategory'])->middleware('permission:categories.create')->name('categories.store');
    Route::patch('/categories/{category}/status', [ProductController::class, 'updateCategoryStatus'])->middleware('permission:categories.update')->name('categories.updateStatus');
    Route::delete('/categories/{category}', [ProductController::class, 'destroyCategory'])->middleware('permission:categories.delete')->name('categories.destroy');

    Route::get('/brands', [BrandController::class, 'index'])->middleware('permission:brands.view')->name('brands.index');
    Route::post('/brands', [BrandController::class, 'store'])->middleware('permission:brands.create')->name('brands.store');
    Route::put('/brands/{brand}', [BrandController::class, 'update'])->middleware('permission:brands.update')->name('brands.update');
    Route::patch('/brands/{brand}/status', [BrandController::class, 'updateStatus'])->middleware('permission:brands.update')->name('brands.updateStatus');
    Route::delete('/brands/{brand}', [BrandController::class, 'destroy'])->middleware('permission:brands.delete')->name('brands.destroy');

    Route::get('/sizes', [SizeController::class, 'index'])->middleware('permission:sizes.view')->name('sizes.index');
    Route::post('/sizes', [SizeController::class, 'store'])->middleware('permission:sizes.create')->name('sizes.store');
    Route::patch('/sizes/{size}/status', [SizeController::class, 'updateStatus'])->middleware('permission:sizes.update')->name('sizes.updateStatus');
    Route::delete('/sizes/{size}', [SizeController::class, 'destroy'])->middleware('permission:sizes.delete')->name('sizes.destroy');

    Route::get('/designs', [DesignController::class, 'index'])->middleware('permission:designs.view')->name('designs.index');
    Route::patch('/designs/{design}/status', [DesignController::class, 'updateStatus'])->middleware('permission:designs.approve')->name('designs.updateStatus');

    Route::get('/humanity', [HumanityController::class, 'index'])->middleware('permission:humanity.view')->name('humanity.index');
    Route::get('/humanity/export', [HumanityController::class, 'export'])->middleware('permission:humanity.export')->name('humanity.export');
    Route::patch('/humanity/{impact}/status', [HumanityController::class, 'updateStatus'])->middleware('permission:humanity.update')->name('humanity.updateStatus');

    Route::get('/bargains', [BargainController::class, 'index'])->middleware('permission:bargains.view')->name('bargains.index');
    Route::patch('/bargains/{offer}', [BargainController::class, 'update'])->middleware('permission:bargains.update')->name('bargains.update');

    Route::get('/supply', [SupplyController::class, 'index'])->middleware('permission:supply.view')->name('supply.index');
    Route::post('/supply/factories', [SupplyController::class, 'storeFactory'])->middleware('permission:supply.create')->name('supply.factories.store');
    Route::delete('/supply/factories/{factory}', [SupplyController::class, 'destroyFactory'])->middleware('permission:supply.delete')->name('supply.factories.destroy');
    Route::post('/supply/materials', [SupplyController::class, 'storeMaterial'])->middleware('permission:supply.create')->name('supply.materials.store');
    Route::patch('/supply/materials/{material}', [SupplyController::class, 'updateMaterial'])->middleware('permission:supply.update')->name('supply.materials.update');
    Route::delete('/supply/materials/{material}', [SupplyController::class, 'destroyMaterial'])->middleware('permission:supply.delete')->name('supply.materials.destroy');
    Route::get('/intelligence', [IntelligenceController::class, 'index'])->middleware('permission:intelligence.view')->name('intelligence.index');

    Route::get('/experience-legacy', [ExperienceLegacyController::class, 'index'])->middleware('permission:experience.view')->name('experience-legacy.index');
    Route::post('/outlets', [ExperienceLegacyController::class, 'storeOutlet'])->middleware('permission:experience.create')->name('outlets.store');
    Route::delete('/outlets/{outlet}', [ExperienceLegacyController::class, 'destroyOutlet'])->middleware('permission:experience.delete')->name('outlets.destroy');
    Route::post('/legacy-clearances', [ExperienceLegacyController::class, 'storeClearance'])->middleware('permission:experience.create')->name('legacy-clearances.store');
    Route::patch('/legacy-clearances/{clearance}', [ExperienceLegacyController::class, 'updateClearance'])->middleware('permission:experience.update')->name('legacy-clearances.update');
    Route::delete('/legacy-clearances/{clearance}', [ExperienceLegacyController::class, 'destroyClearance'])->middleware('permission:experience.delete')->name('legacy-clearances.destroy');

    Route::get('/royalties', [RoyaltyController::class, 'index'])->middleware('permission:royalties.view')->name('royalties.index');
    Route::post('/royalties', [RoyaltyController::class, 'store'])->middleware('permission:royalties.create')->name('royalties.store');
    Route::patch('/royalties/{agreement}', [RoyaltyController::class, 'update'])->middleware('permission:royalties.update')->name('royalties.update');

    Route::get('/pipeline', [PipelineController::class, 'index'])->middleware('permission:pipeline.view')->name('pipeline.index');
    Route::post('/pipeline/{collection}/initialize', [PipelineController::class, 'initialize'])->middleware('permission:pipeline.update')->name('pipeline.initialize');
    Route::patch('/pipeline/stages/{stage}', [PipelineController::class, 'updateStage'])->middleware('permission:pipeline.update')->name('pipeline.updateStage');

    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view')->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.create')->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->middleware('permission:roles.view')->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.update')->name('roles.update');
    Route::post('/roles/{role}/copy', [RoleController::class, 'copy'])->middleware('permission:roles.create')->name('roles.copy');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles.delete')->name('roles.destroy');

    Route::get('/users', [StaffUserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
    Route::post('/users', [StaffUserController::class, 'store'])->middleware('permission:users.create')->name('users.store');
    Route::put('/users/{user}/roles', [StaffUserController::class, 'updateRoles'])->middleware('permission:users.assign_role')->name('users.updateRoles');
    Route::patch('/users/{user}/status', [StaffUserController::class, 'updateStatus'])->middleware('permission:users.update')->name('users.updateStatus');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware('permission:audit.view')->name('audit-logs.index');
});
