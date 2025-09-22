<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuildingController;

Route::middleware(['api.key'])->group(function () {
    Route::get('/buildings', [BuildingController::class, 'index']);

    // Organization routes
    Route::get('/organizations', [\App\Http\Controllers\OrganizationController::class, 'index']);
    Route::get('/organizations/{id}', [\App\Http\Controllers\OrganizationController::class, 'show']);

    // Search by name via query parameter: /api/organizations/search/name?name=...
    Route::get('/organizations/search/name', [\App\Http\Controllers\OrganizationController::class, 'searchByName']);

    // By building id
    Route::get('/organizations/search/building/{buildingId}', [\App\Http\Controllers\OrganizationController::class, 'searchByBuilding']);

    // By activity id (includes descendants)
    Route::get('/organizations/search/activity/{activityId}', [\App\Http\Controllers\OrganizationController::class, 'searchByActivity']);

    // By radius using query params: /api/organizations/search/radius?latitude=..&longitude=..&radius=..
    Route::get('/organizations/search/radius', [\App\Http\Controllers\OrganizationController::class, 'searchByLocation']);

    // By rectangle using query params: /api/organizations/search/rectangle?latMin=..&latMax=..&lngMin=..&lngMax=..
    Route::get('/organizations/search/rectangle', [\App\Http\Controllers\OrganizationController::class, 'searchByRectangle']);
});
