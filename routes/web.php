<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\UserController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $events = Event::withCount('submissions')->whereDate('date', '>=', today())->orderBy('date')->take(6)->get();
    return view('home', compact('events'));
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('events/trash', [EventController::class, 'trash'])->name('events.trash');
    Route::patch('events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
    Route::delete('events/{id}/force', [EventController::class, 'forceDelete'])->name('events.force');
    Route::resource('events', EventController::class)->except(['index', 'show']);

    Route::get('submissions/trash', [SubmissionController::class, 'trash'])->name('submissions.trash');
    Route::patch('submissions/{id}/restore', [SubmissionController::class, 'restore'])->name('submissions.restore');
    Route::delete('submissions/{id}/force', [SubmissionController::class, 'forceDelete'])->name('submissions.force');
    Route::get('submissions/{submission}/pdf', [SubmissionController::class, 'pdf'])->name('submissions.pdf');
    Route::resource('submissions', SubmissionController::class)->except('show');
});

Route::get('events', [EventController::class, 'index'])->name('events.index');
Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');

// Somente o Administrador Mestre (Gate manage-users)
Route::middleware(['auth', 'can:manage-users'])->group(function () {
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
});

require __DIR__ . '/auth.php';
