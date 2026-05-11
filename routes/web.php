<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DogController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\ResolutionController;
use App\Models\Dog;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $lostDogs = Dog::with(['user', 'images'])
        ->where('type', 'lost')
        ->where('status', 'active')
        ->latest()
        ->take(20)
        ->get();

    $adoptionDogs = Dog::with(['user', 'images'])
        ->where('type', 'adoption')
        ->where('status', 'active')
        ->latest()
        ->take(20)
        ->get();

    return view('home', compact('lostDogs', 'adoptionDogs'));
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dogs/create', [DogController::class, 'create'])->name('dogs.create');
    Route::post('/dogs', [DogController::class, 'store'])->name('dogs.store');
    Route::get('/dogs/{dog}/edit', [DogController::class, 'edit'])->name('dogs.edit');
    Route::put('/dogs/{dog}', [DogController::class, 'update'])->name('dogs.update');
    Route::delete('/dogs/{dog}', [DogController::class, 'destroy'])->name('dogs.destroy');
    Route::delete('/dogs/images/{image}', [DogController::class, 'deleteImage'])->name('dogs.images.destroy');

    Route::get('/my-lost', [DogController::class, 'myLost'])->name('dogs.my-lost');

    Route::post('/dogs/{dog}/resolution', [ResolutionController::class, 'store'])->name('dogs.resolutions.store');
});

Route::middleware('admin')->group(function () {
    Route::get('/dogs', [DogController::class, 'index'])->name('dogs.index');

    // Instituições
    Route::resource('institutions', InstitutionController::class)->middleware('admin');

    // Logs
    Route::get('/admin/logs', [\App\Http\Controllers\Admin\LogController::class, 'index'])->name('admin.logs.index');

    // Usuários (Admin)
    Route::resource('admin/users', \App\Http\Controllers\Admin\UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ])->middleware('admin');
});

// Instituições precisam estar acessíveis no registro (público)
Route::get('/institutions/json', function() {
    return \App\Models\Institution::orderBy('name')->get(['id', 'name']);
})->name('institutions.json');

Route::get('/dogs/{dog}', [DogController::class, 'show'])->name('dogs.show');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Rota para limpar cache (apenas para desenvolvimento)
Route::post('/clear-cache', function() {
    \Artisan::call('optimize:clear');
    return response()->json(['success' => true]);
})->name('clear.cache');
