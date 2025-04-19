<?php

use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\Pages\HomeController;
use App\Http\Controllers\Pages\SearchController;
use App\Http\Controllers\Pages\TagController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/employers', [EmployerController::class, 'index'])->name('employers.index');
Route::get('/employers/{employer:id}', [EmployerController::class, 'show'])->name('employers.show');

Route::get('/search', SearchController::class)->name('search');
Route::get('/search/tags/{tag:name}', TagController::class)->name('search.tags');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

Route::middleware('auth')->group(function () {
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');

    Route::get('/jobs/{job:id}/edit', [JobController::class, 'edit'])
        ->can('edit', 'job')
        ->name('jobs.edit');

    Route::patch('/jobs/{job:id}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job:id}', [JobController::class, 'destroy'])->name('jobs.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', HomeController::class)->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

require __DIR__ . '/auth.php';



/*Route::controller(JobController::class)->group(function () {
    Route::get('/jobs', 'index')->name('jobs.index');

    Route::middleware('auth')->group(function () {
        Route::get('/jobs/create', 'create')->name('jobs.create');
        Route::post('/jobs', 'store')->name('jobs.store');

        Route::get('/jobs/{job:id}/edit', 'edit')
            ->can('edit', 'job')
            ->name('jobs.edit');

        Route::patch('/jobs/{job:id}', 'update')->name('jobs.update');
        Route::delete('/jobs/{job:id}', 'destroy')->name('jobs.destroy');
    });
});*/
