
<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Contact routes
Route::resource('contacts', ContactController::class)
    ->only(['index', 'create', 'show'])
    ->parameters(['contacts' => 'id']);

// Company API routes
Route::apiResource('companies', CompanyController::class)
    ->only(['index', 'show'])
    ->parameters(['companies' => 'id']);
