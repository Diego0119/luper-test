<?php

declare(strict_types=1);

use App\Http\Controllers\FileController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\CheckTenantSuspended;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    CheckTenantSuspended::class,
])->group(function () {

    // Página principal → redirige al dashboard o login
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'notes' => \App\Models\Note::where('user_id', auth()->id())->latest()->get(),
            'files' => \App\Models\File::where('user_id', auth()->id())->latest()->get(),
        ]);
    })->middleware(['auth', 'verified'])->name('dashboard');

    // Perfil
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Notes
        Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
        Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

        // Files
        Route::post('/files', [FileController::class, 'store'])->name('files.store');
        Route::delete('/files/{file}', [FileController::class, 'destroy'])->name('files.destroy');
        Route::get('/files/{file}/download', [FileController::class, 'download'])->name('files.download');
    });

    // Auth (login, register, passwords)
    require __DIR__.'/auth.php';
});
