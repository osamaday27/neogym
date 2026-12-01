<?php

use App\Http\Controllers\Gym\classescontroller;
use App\Support\GymPermissions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Staff accounts are provisioned by an owner; public self-registration is disabled.
Auth::routes(['verify' => true, 'register' => false]);

Route::middleware('guest')->get('/', fn () => view('auth.login'));

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth', 'verified'],
    ],
    function () {
        Route::group(['namespace' => 'Application_settings', 'middleware' => 'can:'.GymPermissions::SETTINGS], function () {
            Route::resource('places_settings', 'place_settingsController');
            Route::resource('countries', 'CountriesController');
            Route::get('/city/{id}', 'CityController@getGovernment');
            Route::resource('city', 'CityController');
            Route::resource('government', 'GovernmentController');
            Route::get('/area/{id}', 'areaController@getcity');
            Route::resource('area', 'areaController');
            Route::resource('settings', 'application_settingsController');
            Route::resource('currencies', 'currenciesController');
            Route::resource('nationalities_settings', 'nationalities_settingsController');
        });

        Route::middleware('can:'.GymPermissions::TRAINERS)->group(function () {
            Route::get('classes', [classescontroller::class, 'index'])->name('classes.index');
            Route::get('/classes/create', [classescontroller::class, 'create'])->name('classes.create');
            Route::get('/classes/{id}/edit', [classescontroller::class, 'edit'])->whereNumber('id')->name('classes.edit');
        });

        Route::group(['namespace' => 'dashbord', 'middleware' => 'can:'.GymPermissions::DASHBOARD], function () {
            Route::resource('dashbord', 'dashbordController')->only(['index']);
        });

        Route::group(['namespace' => 'Gym'], function () {
            Route::get('/gym/invoice/print/{id}', 'InvoiceController@print')->whereNumber('id')->name('gym.invoice.print');
            Route::get('/gym/private-plan-sales/print/{id}', 'InvoiceController@printprivateplan')->whereNumber('id')->name('gym.private_plan_sales.print');
        });

        // Former catch-all `/{page}` rendered ANY Blade view by name (view enumeration / data leak). Removed.
        Route::redirect('/home', '/dashbord');
    },
);
