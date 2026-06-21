<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PointController;
use App\Http\Controllers\PolylineController;
use App\Http\Controllers\PolygonController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;

// Halaman publik — tanpa login
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Halaman yang butuh login
Route::middleware('auth')->group(function () {

    // Halaman
    Route::get('/map', [PageController::class, 'map'])->name('map');
    Route::get('/table', [PageController::class, 'table'])->name('table');

    // GeoJSON
    Route::get('/geojson/points', [PointController::class, 'geojson'])->name('geojson_points');
    Route::get('/geojson/polylines', [PolylineController::class, 'geojson'])->name('geojson_polylines');
    Route::get('/geojson/polygons', [PolygonController::class, 'geojson'])->name('geojson_polygons');

    // Points CRUD
    Route::post('/points', [PointController::class, 'store'])->name('points.store');
    Route::get('/points/{id}/edit', [PointController::class, 'edit'])->name('points.edit');
    Route::put('/points/{id}', [PointController::class, 'update'])->name('points.update');
    Route::delete('/points/{id}', [PointController::class, 'destroy'])->name('points.delete');

    // Polylines CRUD
    Route::post('/polylines', [PolylineController::class, 'store'])->name('polylines.store');
    Route::get('/polylines/{id}/edit', [PolylineController::class, 'edit'])->name('polylines.edit');
    Route::put('/polylines/{id}', [PolylineController::class, 'update'])->name('polylines.update');
    Route::delete('/polylines/{id}', [PolylineController::class, 'destroy'])->name('polylines.delete');

    // Polygons CRUD
    Route::post('/polygons', [PolygonController::class, 'store'])->name('polygon.store');
    Route::get('/polygons/{id}/edit', [PolygonController::class, 'edit'])->name('polygons.edit');
    Route::put('/polygons/{id}', [PolygonController::class, 'update'])->name('polygons.update');
    Route::delete('/polygons/{id}', [PolygonController::class, 'destroy'])->name('polygons.delete');

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
