<?php

use App\Models\CaseManagement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Hello' => 'World!'];
});

require __DIR__.'/auth.php';

Route::prefix('public')->group(function () {
    Route::prefix('citizen')->name('citizen.')->group(function () {
        Route::post('/nik', [\App\Http\Controllers\CitizenController::class, 'nik'])->name('nik');
        Route::post('/kk', [\App\Http\Controllers\CitizenController::class, 'kk'])->name('kk');
        Route::post('/name', [\App\Http\Controllers\CitizenController::class, 'name'])->name('name');
    });

    Route::prefix('/bank-account')->name('bank-account.')->group(function () {
        Route::get('/bank', [\App\Http\Controllers\BankAccountController::class, 'bankCode'])->name('code');
        Route::post('/bank', [\App\Http\Controllers\BankAccountController::class, 'bank'])->name('bank');
        Route::post('/ewallet', [\App\Http\Controllers\BankAccountController::class, 'ewallet'])->name('ewallet');
    });

    Route::prefix('companies')->name('company.')->group(function () {
        Route::post('/', [\App\Http\Controllers\CompanyController::class, 'search'])->name('search');
        Route::get('/{id}', [\App\Http\Controllers\CompanyController::class, 'show'])->name('show');
    });

    Route::post('/msisdn', [\App\Http\Controllers\MsisdnController::class, 'search'])->name('msisdn.search');

    Route::prefix('/vehicle')->group(function () {
        Route::post('/', [\App\Http\Controllers\VehicleController::class, 'search'])->name('vehicle.search');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/info', [\App\Http\Controllers\InfoController::class, 'index'])->name('info');

    Route::get('/full-search', [\App\Http\Controllers\FullSearchController::class, 'index'])->name('full-search');

    Route::middleware('can:citizen')->prefix('citizen')->name('citizen.')->group(function () {
        Route::post('/nik', [\App\Http\Controllers\CitizenController::class, 'nik'])->name('nik');
        Route::post('/kk', [\App\Http\Controllers\CitizenController::class, 'kk'])->name('kk');
        Route::post('/name', [\App\Http\Controllers\CitizenController::class, 'name'])->name('name');
    });

    Route::middleware('can:vehicle')->prefix('/vehicle')->group(function () {
        Route::post('/', [\App\Http\Controllers\VehicleController::class, 'search'])->name('vehicle.search');
    });

    Route::middleware('can:bank-account')->prefix('/bank-account')->name('bank-account.')->group(function () {
        Route::get('/bank', [\App\Http\Controllers\BankAccountController::class, 'bankCode'])->name('code');
        Route::post('/bank', [\App\Http\Controllers\BankAccountController::class, 'bank'])->name('bank');
        Route::post('/ewallet', [\App\Http\Controllers\BankAccountController::class, 'ewallet'])->name('ewallet');
    });

    Route::middleware('can:company')->prefix('companies')->name('company.')->group(function () {
        Route::post('/', [\App\Http\Controllers\CompanyController::class, 'search'])->name('search');
        Route::get('/{id}', [\App\Http\Controllers\CompanyController::class, 'show'])->name('show');
    });

    Route::post('/msisdn', [\App\Http\Controllers\MsisdnController::class, 'search'])->name('msisdn.search');

    Route::middleware('can:gojek')->prefix('/gojek')->name('gojek.')->group(function () {
        Route::post('/', [\App\Http\Controllers\GojekController::class, 'search'])->name('search');
        Route::post('/bookings', [\App\Http\Controllers\GojekController::class, 'bookings'])->name('bookings');
    });

    Route::middleware('can:imigration')->prefix('/imigration')->name('imigration.')->group(function () {
        Route::post('/passport', [\App\Http\Controllers\PassportController::class, 'search'])->name('passport.search');
        Route::post('/cross-border', [\App\Http\Controllers\CrossBorderController::class, 'search'])->name('cross-border.search');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProfileController::class, 'index'])->name('index');
        Route::patch('/', [\App\Http\Controllers\ProfileController::class, 'update'])->name('update');
        Route::get('/activities', [\App\Http\Controllers\ProfileController::class, 'activities'])->name('activities');
        //Route::put('/password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');
    });

    Route::prefix('biznet')->name('biznet.')->group(function () {
        Route::post('/', [\App\Http\Controllers\BiznetController::class, 'search'])->name('search');
        Route::get('/{id}', [\App\Http\Controllers\BiznetController::class, 'show'])->name('show');
    });

    Route::prefix('other-leak')->name('other-leak.')->group(function () {
        Route::post('/', [\App\Http\Controllers\LeakController::class, 'search'])->name('search');
    });

    Route::prefix('my-pertamina')->name('my-pertamina.')->group(function () {
        Route::post('/', [\App\Http\Controllers\MyPertaminaController::class, 'search'])->name('search');
        Route::get('/{id}', [\App\Http\Controllers\MyPertaminaController::class, 'show'])->name('show');
    });

    Route::prefix('stealer')->name('stealer.')->group(function () {
        Route::post('/', [\App\Http\Controllers\StealerController::class, 'search'])->name('search');
    });

    Route::prefix('cases')->group(function () {
        Route::get('/', [\App\Http\Controllers\CaseController::class, 'index'])->name('case');
        Route::post('/', [\App\Http\Controllers\CaseController::class, 'store'])->name('store');
        Route::post('/{id}', [\App\Http\Controllers\CaseController::class, 'update'])->name('update');
        Route::get('/{id}', [\App\Http\Controllers\CaseController::class, 'show'])->name('show');
        Route::delete('/{id}', [\App\Http\Controllers\CaseController::class, 'destroy'])->name('destroy');
        Route::put('/{caseManagement}', [\App\Http\Controllers\CaseController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{caseManagement}/comments', [\App\Http\Controllers\CaseController::class, 'getComment'])->name('getComment');
        Route::post('/{caseManagement}/comments', [\App\Http\Controllers\CaseController::class, 'storeComment'])->name('storeComment');
        Route::put('/{caseManagement}/comments', [\App\Http\Controllers\CaseController::class, 'updateComment'])->name('updateComment');
        Route::delete('/{caseManagement}/comments', [\App\Http\Controllers\CaseController::class, 'destroyComment'])->name('destroyComment');
    });
	
	Route::prefix('domestic-flights')->group(function () {

        // AP 2
        Route::get('/2/', [\App\Http\Controllers\Ap2Controller::class, 'index'])->name('index2');
        //Route::get('/2/today', [\App\Http\Controllers\Ap2Controller::class, 'todayStatistic'])->name('today-statistic2');
        Route::get('/{id}', [\App\Http\Controllers\Ap2Controller::class, 'show'])->name('show2');
        Route::post('/passenger', [\App\Http\Controllers\Ap2Controller::class, 'searchPassenger'])->name('search-passenger2');
    });
	
    Route::prefix('region')
        ->name('region.')
        ->controller(\App\Http\Controllers\RegionController::class)
        ->group(function () {
            Route::get('prov', 'prov')->name('prov');
            Route::post('kab', 'kab')->name('kab');
            Route::post('kec', 'kec')->name('kec');
            Route::post('kel', 'kel')->name('kel');
        });

    Route::middleware('role:admin')->group(function () {
        Route::prefix('roles')->name('role.')->group(function () {
            Route::get('/', [\App\Http\Controllers\RoleController::class, 'index'])->name('index');
            Route::post('/',[\App\Http\Controllers\RoleController::class, 'store'])->name('store');
            Route::get('/{role:name}', [\App\Http\Controllers\RoleController::class, 'show'])->name('show');
            Route::put('/{role:name}', [\App\Http\Controllers\RoleController::class, 'update'])->name('update');
            Route::delete('/{role:name}', [\App\Http\Controllers\RoleController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('permissions')->name('permission.')->group(function () {
            Route::get('/', [\App\Http\Controllers\PermissionController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\PermissionController::class, 'store'])->name('store');
            Route::get('/{permission}', [\App\Http\Controllers\PermissionController::class, 'show'])->name('show');
            Route::put('/{permission}', [\App\Http\Controllers\PermissionController::class, 'update'])->name('update');
            Route::delete('/{permission:name}', [\App\Http\Controllers\PermissionController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('log')->name('log.')->group(function () {
            Route::get('/activities', [\App\Http\Controllers\Log\ActivityController::class, 'index'])->name('activity');
            Route::get('/auth', [\App\Http\Controllers\Log\AuthController::class, 'index'])->name('activity');
        });

        Route::prefix('users')->name('user.')->group(function () {
            Route::get('/', [\App\Http\Controllers\UserController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\UserController::class, 'store'])->name('store');
            Route::get('/{user}', [\App\Http\Controllers\UserController::class, 'show'])->name('show');
            Route::put('/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('destroy');
        });
    });
});
