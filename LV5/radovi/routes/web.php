<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PrijavaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// SetLocale vrijedi za sve rute (i za prijavu/registraciju iz auth.php)
Route::middleware([SetLocale::class])->group(function () {

    Route::get('/', function () {
        return view('welcome');
    });

    // Promjena jezika: /lang/hr ili /lang/en
    Route::get('/lang/{locale}', function (string $locale) {
        abort_unless(in_array($locale, ['hr', 'en'], true), 404);
        session(['locale' => $locale]);

        return back();
    })->name('lang');

    Route::middleware('auth')->group(function () {

        // Nakon prijave svaka uloga ide na svoju početnu stranicu
        Route::get('/dashboard', function (Request $request) {
            return match ($request->user()->role) {
                'admin'     => redirect()->route('admin.users.index'),
                'nastavnik' => redirect()->route('tasks.index'),
                default     => redirect()->route('student.tasks'),
            };
        })->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ---- ADMIN: dodjela uloga ----
        Route::middleware(EnsureRole::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/korisnici', [AdminUserController::class, 'index'])->name('users.index');
            Route::patch('/korisnici/{user}/uloga', [AdminUserController::class, 'update'])->name('users.role');
        });

        // ---- NASTAVNIK: radovi i prijave ----
        Route::middleware(EnsureRole::class . ':nastavnik')->group(function () {
            Route::get('/radovi', [TaskController::class, 'index'])->name('tasks.index');
            Route::get('/radovi/novi', [TaskController::class, 'create'])->name('tasks.create');
            Route::post('/radovi', [TaskController::class, 'store'])->name('tasks.store');
            Route::delete('/radovi/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

            Route::get('/prijave', [PrijavaController::class, 'index'])->name('prijave.index');
            Route::post('/prijave/{task}/{prijava}/prihvati', [PrijavaController::class, 'accept'])->name('prijave.accept');
        });

        // ---- STUDENT: popis radova i prijava ----
        Route::middleware(EnsureRole::class . ':student')->prefix('student')->name('student.')->group(function () {
            Route::get('/radovi', [StudentController::class, 'tasks'])->name('tasks');
            Route::post('/radovi/{task}/prijava', [StudentController::class, 'apply'])->name('apply');
            Route::delete('/prijave/{prijava}', [StudentController::class, 'withdraw'])->name('withdraw');
        });
    });

    require __DIR__ . '/auth.php';
});