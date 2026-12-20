<?php

use App\Http\Controllers\CampusController;
use App\Http\Controllers\FacilityItemController;
use Illuminate\Support\Facades\Route;

Route::get('/campus', [CampusController::class, 'campus'])->name('api.campus');

Route::get('/rooms', [CampusController::class, 'rooms'])->name('api.rooms.index');
Route::post('/rooms', [CampusController::class, 'storeRoom'])->name('api.rooms.store');
Route::get('/rooms/{room}', [CampusController::class, 'showRoom'])->name('api.rooms.show');
Route::patch('/rooms/{room}', [CampusController::class, 'updateRoom'])->name('api.rooms.update');
Route::post('/rooms/{room}/facility-preset', [FacilityItemController::class, 'applyRoomPreset'])->name('api.rooms.facility-preset');

Route::patch('/buildings/{building}', [CampusController::class, 'updateBuilding'])->name('api.buildings.update');

Route::get('/facility-items', [FacilityItemController::class, 'index'])->name('api.facility-items.index');
Route::post('/facility-items', [FacilityItemController::class, 'store'])->name('api.facility-items.store');
Route::patch('/facility-items/{facilityItem}', [FacilityItemController::class, 'update'])->name('api.facility-items.update');
Route::delete('/facility-items/{facilityItem}', [FacilityItemController::class, 'destroy'])->name('api.facility-items.destroy');
