<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\countryController;
use App\Http\Controllers\Admin\catagoryController;
use App\Http\Controllers\Admin\continentController;
use App\Http\Controllers\Admin\themesController;
use App\Http\Controllers\Admin\listingController;
use App\Http\Controllers\Admin\Placecontroller;
use App\Http\Controllers\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Frontend\HomeController;


/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/package', [HomeController::class, 'package'])->name('package');


Route::get('/packages/continent/{id}', [HomeController::class, 'packagesByContinent'])->name('packages.continent');
Route::get('/packages/theme/{id}', [HomeController::class, 'packagesByTheme'])->name('packages.theme');
Route::get('/packages/country/{id}', [HomeController::class, 'packagesBycountry'])->name('packages.country');
Route::get('/packages/category/{id}', [HomeController::class, 'packagesByCategory'])->name('packages.category');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Country
    Route::get('/country', [countryController::class, 'index'])->name('country.index');
    Route::get('/country/create', [countryController::class, 'create'])->name('country.create');
    Route::post('/country/store', [countryController::class, 'store'])->name('country.store');
    Route::delete('/country/{id}', [countryController::class, 'destroy'])->name('country.destroy');
    Route::get('/country/{id}/edit', [countryController::class, 'edit'])->name('country.edit');
    Route::put('/country/{id}', [countryController::class, 'update'])->name('country.update');

    //place
    Route::get('/place', [PlaceController::class, 'placeindex'])->name('place.index');
    Route::get('/place/create', [PlaceController::class, 'placecreate'])->name('place.create');
    Route::post('/place/store', [PlaceController::class, 'placestore'])->name('place.store');
    Route::delete('/place/{id}', [PlaceController::class, 'placedestroy'])->name('place.destroy');
    Route::get('/place/{id}/edit', [PlaceController::class, 'placeedit'])->name('place.edit');
    Route::put('/place/{id}', [PlaceController::class, 'placeupdate'])->name('place.update');

    // Category
    Route::get('/catagory', [catagoryController::class, 'index'])->name('Catagory.index');
    Route::get('/catagory/create', [catagoryController::class, 'create'])->name('Catagory.create');
    Route::post('/catagory/store', [catagoryController::class, 'store'])->name('Catagory.store');
    Route::delete('/catagory/{id}', [catagoryController::class, 'destroy'])->name('Catagory.destroy');
    Route::get('/catagory/{id}/edit', [catagoryController::class, 'edit'])->name('Catagory.edit');
    Route::put('/catagory/{id}', [catagoryController::class, 'update'])->name('Catagory.update');

    // Continent
    Route::get('/continent', [continentController::class, 'index'])->name('continent.index');
    Route::get('/continent/create', [continentController::class, 'create'])->name('continent.create');
    Route::post('/continent/store', [continentController::class, 'store'])->name('continent.store');
    Route::delete('/continent/{id}', [continentController::class, 'destroy'])->name('continent.destroy');
    Route::get('/continent/{id}/edit', [continentController::class, 'edit'])->name('continent.edit');
    Route::put('/continent/{id}', [continentController::class, 'update'])->name('continent.update');

    // Theme
    Route::get('/theme', [themesController::class, 'index'])->name('theme.index');
    Route::get('/theme/create', [themesController::class, 'create'])->name('theme.create');
    Route::post('/theme/store', [themesController::class, 'store'])->name('theme.store');
    Route::delete('/theme/{id}', [themesController::class, 'destroy'])->name('theme.destroy');
    Route::get('/theme/{id}/edit', [themesController::class, 'edit'])->name('theme.edit');
    Route::put('/theme/{id}', [themesController::class, 'update'])->name('theme.update');

    //Sub Theme
    Route::get('/subtheme', [themesController::class, 'subthemeindex'])->name('subtheme.index');
    Route::get('/subtheme/create', [themesController::class, 'subthemecreate'])->name('subtheme.create');
    Route::post('/subtheme/store', [themesController::class, 'subthemestore'])->name('subtheme.store');
    Route::delete('/subtheme/{id}', [themesController::class, 'subthemedestroy'])-> name('subtheme.destroy');
    Route::get('/subtheme/{id}/edit', [themesController::class, 'subthemeedit'])->name('subtheme.edit');
    Route::put('/subtheme/{id}', [themesController::class, 'subthemeupdate'])->name('subtheme.update');
    
    // Listing
    Route::get('/listing', [listingController::class, 'index'])->name('listing.index');
    Route::get('/listing/create', [listingController::class, 'create'])->name('listing.create');
    Route::post('/listing/store', [listingController::class, 'store'])->name('listing.store');
    Route::delete('/listing/{id}', [listingController::class, 'destroy'])->name('listing.destroy');
    Route::get('/listing/{id}/edit', [listingController::class, 'edit'])->name('listing.edit');
    Route::put('/listing/{id}', [listingController::class, 'update'])->name('listing.update');

});
