<?php

use App\Models\LegalNotice;
use Illuminate\Support\Facades\Route;

// Public Routes (Visitor-facing, no authentication required)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/species', function () {
    if (auth()->check()) {
        return redirect('/admin/dashboard');
    }
    return view('public.species-list');
})->name('species.index');

Route::get('/species/{species}', function (\App\Models\Species $species) {
    if (auth()->check()) {
        return redirect('/admin/dashboard');
    }
    return view('public.species-detail', ['species' => $species]);
})->name('species.show');

Route::get('/discover-butterflies', function () {
    if (auth()->check()) {
        return redirect('/admin/dashboard');
    }
    return view('public.discover-butterflies');
})->name('discover.index');

Route::get('/plants/{plant}', function (\App\Models\Plant $plant) {
    if (auth()->check()) {
        return redirect('/admin/dashboard');
    }
    return view('public.plant-detail', ['plant' => $plant]);
})->name('plants.show');

Route::get('/map', function () {
    if (auth()->check()) {
        return redirect('/admin/dashboard');
    }
    return view('public.map');
})->name('map.index');

Route::prefix('api/map')->group(function () {
    Route::get('areas/{code}/meta', [\App\Http\Controllers\PublicMapAreaController::class, 'meta']);
    Route::get('areas/{code}/geometry', [\App\Http\Controllers\PublicMapAreaController::class, 'geometry']);
});

Route::get('/changelog', function () {
    if (auth()->check()) {
        return redirect('/admin/changelog');
    }
    return view('public.changelog');
})->name('changelog.index');

Route::get('/impressum', function () {
    return view('public.impressum', [
        'legalNotice' => LegalNotice::current(),
    ]);
})->name('impressum.index');


// Admin Routes (authenticated)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('species', function () {
        return view('admin.species');
    })->name('species.index');

    Route::get('species/{species}', function (\App\Models\Species $species) {
        return view('admin.species-detail', ['species' => $species]);
    })->name('species.show');

    Route::get('tags', function () {
        return view('admin.tags');
    })->name('tags.index');

    Route::get('families', function () {
        return redirect()->route('admin.families.butterflies');
    })->name('families.index');
    Route::get('families/butterflies', function () {
        return view('admin.families-butterflies');
    })->name('families.butterflies');
    Route::get('families/plants', function () {
        return view('admin.families-plants');
    })->name('families.plants');

    Route::get('habitats', function () {
        return view('admin.habitats');
    })->name('habitats.index');

    Route::get('plants', function () {
        return view('admin.plants');
    })->name('plants.index');

    Route::get('life-forms', function () {
        return view('admin.life-forms');
    })->name('life-forms.index');

    Route::get('threat-categories', function () {
        return view('admin.threat-categories');
    })->name('threat-categories.index');

    Route::get('distribution-areas', function () {
        return view('admin.distribution-areas');
    })->name('distribution-areas.index');

    Route::get('distribution-area-levels', function () {
        return view('admin.distribution-area-levels');
    })->name('distribution-area-levels.index');

    Route::get('changelog', function () {
        return view('admin.changelog');
    })->name('changelog.index');

    Route::get('impressum', function () {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return view('admin.impressum');
    })->name('impressum.index');

    Route::get('users', function () {
        return view('admin.users');
    })->name('user.index');

    Route::get('species/{species}/generations', function ($speciesId) {
        return view('admin.generations', ['speciesId' => $speciesId]);
    })->name('generations.index');
    Route::get('species/{species}/speciesDistributionAreas', function ($speciesId) {
        return view('admin.species-distribution-areas', ['speciesId' => $speciesId]);
    })->name('speciesDistributionAreas.index');
    Route::get('species/{species}/speciesPlants', function ($speciesId) {
        return view('admin.species-plants', ['speciesId' => $speciesId]);
    })->name('speciesPlants.index');

    Route::get('families/{family}/subfamilies', function ($familyId) {
        return view('admin.subfamilies', ['familyId' => $familyId]);
    })->name('subfamilies.index');

    Route::get('subfamilies/{subfamily}/tribes', function ($subfamilyId) {
        return view('admin.tribes', ['subfamilyId' => $subfamilyId]);
    })->name('tribes.index');

    Route::get('subfamilies/{subfamily}/genera', function ($subfamilyId) {
        return view('admin.genera', ['subfamilyId' => $subfamilyId]);
    })->name('genera.index');
});

Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
