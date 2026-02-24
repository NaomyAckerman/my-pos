<?php
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'login');

// ! UTILS
Route::get('/nas/{path}', [App\Http\Controllers\Util\StorageController::class, 'nas'])->where('path', '.*')->name('storage.nas');

// ! GLOBAL MODE
Route::get('/welcome', function () {
    return view('pages.welcome');
});

// ! AUTH MODE
Route::middleware('auth')->group(function () {

    // * DASHBOARD
    Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // * USER
    Route::prefix('user')->name('user.')->middleware('permission:user.view')->group(function () {
        Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\UserController::class, 'userDt'])->name('dt');
        Route::post('/store', [App\Http\Controllers\UserController::class, 'store'])->name('store')
            ->middleware('permission:user.create');
        Route::put('/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('update')
            ->middleware('permission:user.update');
        Route::delete('/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('destroy')
            ->middleware('permission:user.delete');
        Route::put('/{user}/change-status', [App\Http\Controllers\UserController::class, 'changeStatus'])
            ->name('change-status')
            ->middleware('permission:user.update');
    });

    // * ACL
    Route::prefix('acl')->name('acl.')->group(function () {

        // * ROLE
        Route::prefix('role')->name('role.')->middleware('permission:role.view')->group(function () {
            Route::get('/', [App\Http\Controllers\Acl\RoleController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Acl\RoleController::class, 'create'])->name('create')
                ->middleware('permission:role.create');
            Route::post('/store', [App\Http\Controllers\Acl\RoleController::class, 'store'])->name('store')
                ->middleware('permission:role.create');
            Route::get('/{role}', [App\Http\Controllers\Acl\RoleController::class, 'edit'])->name('edit')
                ->middleware('permission:role.update');
            Route::put('/{role}', [App\Http\Controllers\Acl\RoleController::class, 'update'])->name('update')
                ->middleware('permission:role.update');
            Route::delete('/{role}', [App\Http\Controllers\Acl\RoleController::class, 'destroy'])->name('destroy')
                ->middleware('permission:role.delete');
            Route::middleware('permission:role-assign.view')->group(function () {
                Route::get('/{role}/user', [App\Http\Controllers\Acl\RoleController::class, 'user'])->name('user');
                Route::get('/{role}/user/dt', [App\Http\Controllers\Acl\RoleController::class, 'userDt'])->name('user.dt');
                Route::post('/{role}/user/store', [App\Http\Controllers\Acl\RoleController::class, 'userStore'])->name('user.store')
                    ->middleware('permission:role-assign.create');
                Route::post('/{role}/user/delete', [App\Http\Controllers\Acl\RoleController::class, 'userDestroy'])->name('user.destroy')
                    ->middleware('permission:role-assign.delete');
            });
        });

        // * PERMISSION
        Route::prefix('permission')->name('permission.')->middleware('permission:permission.view')->group(function () {
            Route::get('/', [App\Http\Controllers\Acl\PermissionController::class, 'index'])->name('index');
            Route::get('/dt', [App\Http\Controllers\Acl\PermissionController::class, 'permissionDt'])->name('dt');
            Route::post('/store', [App\Http\Controllers\Acl\PermissionController::class, 'store'])->name('store')
                ->middleware('permission:permission.create');
            Route::put('/{feature}', [App\Http\Controllers\Acl\PermissionController::class, 'update'])->name('update')
                ->middleware('permission:permission.update');
            Route::delete('/{feature}', [App\Http\Controllers\Acl\PermissionController::class, 'destroy'])->name('destroy')
                ->middleware('permission:permission.delete');
        });
    });

    // * AUTH
    Route::name('auth.')->group(function () {
        Route::get('/logout', [App\Http\Controllers\Auth\SessionController::class, 'logout'])->name('logout');
    });

    // * SETTING
    Route::prefix('setting')->name('setting.')->middleware('permission:setting.view')->group(function () {
        Route::get('/', [App\Http\Controllers\SysConfigController::class, 'index'])->name('index');
        Route::prefix('update')->name('update.')->middleware('permission:setting.update')->group(function () {
            Route::put('/store', [App\Http\Controllers\SysConfigController::class, 'updateStore'])->name('store');
            Route::put('/payment', [App\Http\Controllers\SysConfigController::class, 'updatePayment'])->name('payment');
        });
    });

    // * LOCATION
    Route::prefix('location')->name('location.')->middleware('permission:location.view')->group(function () {
        Route::get('/', [App\Http\Controllers\LocationController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\LocationController::class, 'locationDt'])->name('dt');
        Route::post('/store', [App\Http\Controllers\LocationController::class, 'store'])->name('store')
            ->middleware('permission:location.create');
        Route::put('/{location}', [App\Http\Controllers\LocationController::class, 'update'])->name('update')
            ->middleware('permission:location.update');
        Route::delete('/{location}', [App\Http\Controllers\LocationController::class, 'destroy'])->name('destroy')
            ->middleware('permission:location.delete');
        Route::put('/{location}/change-status', [App\Http\Controllers\LocationController::class, 'changeStatus'])
            ->name('change-status')
            ->middleware('permission:location.update');
    });

    // * CATEGORY
    Route::prefix('category')->name('category.')->middleware('permission:category.view')->group(function () {
        Route::get('/', [App\Http\Controllers\CategoryController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\CategoryController::class, 'categoryDt'])->name('dt');
        Route::post('/store', [App\Http\Controllers\CategoryController::class, 'store'])->name('store')
            ->middleware('permission:category.create');
        Route::put('/{category}', [App\Http\Controllers\CategoryController::class, 'update'])->name('update')
            ->middleware('permission:category.update');
        Route::delete('/{category}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('destroy')
            ->middleware('permission:category.delete');
        Route::put('/{category}/change-status', [App\Http\Controllers\CategoryController::class, 'changeStatus'])
            ->name('change-status')
            ->middleware('permission:category.update');
    });

    // * UNIT
    Route::prefix('unit')->name('unit.')->middleware('permission:unit.view')->group(function () {
        Route::get('/', [App\Http\Controllers\UnitController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\UnitController::class, 'unitDt'])->name('dt');
        Route::post('/store', [App\Http\Controllers\UnitController::class, 'store'])->name('store')
            ->middleware('permission:unit.create');
        Route::put('/{unit}', [App\Http\Controllers\UnitController::class, 'update'])->name('update')
            ->middleware('permission:unit.update');
        Route::delete('/{unit}', [App\Http\Controllers\UnitController::class, 'destroy'])->name('destroy')
            ->middleware('permission:unit.delete');
    });

    // * PRODUCT
    Route::prefix('product')->name('product.')->middleware('permission:product.view')->group(function () {
        Route::get('/', [App\Http\Controllers\ProductController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\ProductController::class, 'productDt'])->name('dt');
        Route::get('/create', [App\Http\Controllers\ProductController::class, 'create'])->name('create')
            ->middleware('permission:product.create');
        Route::post('/store', [App\Http\Controllers\ProductController::class, 'store'])->name('store')
            ->middleware('permission:product.create');
        Route::get('/{product}', [App\Http\Controllers\ProductController::class, 'edit'])->name('edit')
            ->middleware('permission:product.update');
        Route::put('/{product}', [App\Http\Controllers\ProductController::class, 'update'])->name('update')
            ->middleware('permission:product.update');
        Route::delete('/{product}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('destroy')
            ->middleware('permission:product.delete');
        Route::put('/{product}/change-status', [App\Http\Controllers\ProductController::class, 'changeStatus'])
            ->name('change-status')
            ->middleware('permission:product.update');
        Route::delete('/units/{product_unit}', [App\Http\Controllers\ProductController::class, 'destroyUnit'])->name('units.destroy')
            ->middleware('permission:product.update');
    });

    // * CUSTOMER
    Route::prefix('customer')->name('customer.')->middleware('permission:customer.view')->group(function () {
        Route::get('/', [App\Http\Controllers\CustomerController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\CustomerController::class, 'customerDt'])->name('dt');
        Route::post('/store', [App\Http\Controllers\CustomerController::class, 'store'])->name('store')
            ->middleware('permission:customer.create');
        Route::put('/{customer}', [App\Http\Controllers\CustomerController::class, 'update'])->name('update')
            ->middleware('permission:customer.update');
        Route::delete('/{customer}', [App\Http\Controllers\CustomerController::class, 'destroy'])->name('destroy')
            ->middleware('permission:customer.delete');
        Route::put('/{customer}/change-status', [App\Http\Controllers\CustomerController::class, 'changeStatus'])
            ->name('change-status')
            ->middleware('permission:customer.update');
    });

    // * SUPPLIER
    Route::prefix('supplier')->name('supplier.')->middleware('permission:supplier.view')->group(function () {
        Route::get('/', [App\Http\Controllers\SupplierController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\SupplierController::class, 'supplierDt'])->name('dt');
        Route::post('/store', [App\Http\Controllers\SupplierController::class, 'store'])->name('store')
            ->middleware('permission:supplier.create');
        Route::put('/{supplier}', [App\Http\Controllers\SupplierController::class, 'update'])->name('update')
            ->middleware('permission:supplier.update');
        Route::delete('/{supplier}', [App\Http\Controllers\SupplierController::class, 'destroy'])->name('destroy')
            ->middleware('permission:supplier.delete');
        Route::put('/{supplier}/change-status', [App\Http\Controllers\SupplierController::class, 'changeStatus'])
            ->name('change-status')
            ->middleware('permission:supplier.update');
    });

    // * CASHIER
    Route::prefix('cashier')->name('cashier.')->middleware('permission:cashier.view')->group(function () {
        Route::get('/', [App\Http\Controllers\CashierController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\CashierController::class, 'dt'])->name('dt');

        Route::prefix('cart')->name('cart.')->group(function () {
            Route::get('/dt', [App\Http\Controllers\CartController::class, 'dt'])->name('dt');
            Route::post('/store', [App\Http\Controllers\CartController::class, 'store'])->name('store');
            Route::put('/update/{cart_item}', [App\Http\Controllers\CartController::class, 'update'])->name('update');
            Route::delete('/destroy/{cart_item}', [App\Http\Controllers\CartController::class, 'destroy'])->name('destroy');
            Route::put('/change-unit/{cart_item}', [App\Http\Controllers\CartController::class, 'changeUnit'])->name('change-unit');
        });

        Route::prefix('customer')->name('customer.')->group(function () {
            Route::post('/store', [App\Http\Controllers\CustomerController::class, 'store'])->name('store');
            Route::get('/get-data', [App\Http\Controllers\CustomerController::class, 'getCustomer'])->name('get-data');
        });

        Route::post('/pay', [App\Http\Controllers\CashierController::class, 'pay'])->name('pay');
    });

    Route::get('/transaction/{sale:invoice_no}', [\App\Http\Controllers\SaleController::class, 'invoice'])->name('invoice');

    // * SALE
    Route::prefix('sale')->name('sale.')->middleware('permission:sale.view')->group(function () {
        Route::get('/', [App\Http\Controllers\SaleController::class, 'index'])->name('index');
        Route::get('/dt', [App\Http\Controllers\SaleController::class, 'saleDt'])->name('dt');
    });
});

// ! GUEST MODE
Route::middleware('guest')->group(function () {

    // * AUTH
    Route::middleware('guest')->name('auth.')->group(function () {
        Route::get('/login', [App\Http\Controllers\Auth\SessionController::class, 'login'])->name('login');
        Route::post('/login', [App\Http\Controllers\Auth\SessionController::class, 'loginProcess'])->name('login-process');
    });
});
