<?php
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api')->group(function () {
    // Events routes
    Route::prefix('events')->group(function () {
        Route::get('/', [EventController::class, 'index']); // GET /api/events?page=1&per_page=10
        Route::get('/all', [EventController::class, 'all']); // GET /api/events/all (untuk statistik)
        Route::post('/', [EventController::class, 'store']); // POST /api/events
        Route::get('/{id}', [EventController::class, 'show']); // GET /api/events/{id}
        Route::put('/{id}', [EventController::class, 'update']); // PUT /api/events/{id}
        Route::delete('/{id}', [EventController::class, 'destroy']); // DELETE /api/events/{id}
        
        // Form data endpoint
        Route::get('/form/data', [EventController::class, 'getFormData']); // GET /api/events/form/data
    });

    // Companies routes
    Route::prefix('companies')->group(function () {
        Route::get('/', [CompanyController::class, 'index']); // GET /api/companies
        Route::post('/', [CompanyController::class, 'store']); // POST /api/companies
        Route::get('/{id}', [CompanyController::class, 'show']); // GET /api/companies/{id}
        Route::put('/{id}', [CompanyController::class, 'update']); // PUT /api/companies/{id}
        Route::delete('/{id}', [CompanyController::class, 'destroy']); // DELETE /api/companies/{id}
    });

    // Tasks routes
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']); // GET /api/tasks
        Route::post('/', [TaskController::class, 'store']); // POST /api/tasks
        Route::get('/{id}', [TaskController::class, 'show']); // GET /api/tasks/{id}
        Route::put('/{id}', [TaskController::class, 'update']); // PUT /api/tasks/{id}
        Route::delete('/{id}', [TaskController::class, 'destroy']); // DELETE /api/tasks/{id}
    });
});

// Fallback route untuk handle 404
Route::fallback(function(){
    return response()->json([
        'success' => false,
        'message' => 'API endpoint not found'
    ], 404);
});