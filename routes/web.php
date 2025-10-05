<?php

use App\Models\Faculty;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('candidate.home');
        }
    }
    return view('welcome'); 
});

    Route::get('/aboutus', function () {
        return view('aboutus');
    })->name('aboutus');

    Route::get('/aktivni-konkursi', [FacultyController::class, 'guestInfo'])
    ->name('guest.info');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/candidate/home', function () {
        $faculties = Faculty::with('departments')
            ->where('active', true)
            ->get();

        return view('candidate.home', compact('faculties'));
    })->name('candidate.home');

    Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}/review', [ApplicationController::class, 'review'])->name('applications.review');
    Route::put('/applications/{id}/review', [ApplicationController::class, 'updateDocuments'])->name('applications.updateDocuments');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show'); 
    Route::get('/applications/{application}/documents/{documentId}', [ApplicationController::class, 'showDocument'])
    ->name('applications.documents.show');


    Route::get('/faculties/{faculty}/departments', [FacultyController::class, 'showDepartments'])
    ->name('faculties.departments');

});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin dashboard
    
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
                                
    // Prikaz prijava po fakultetu
    Route::get('/applications', [AdminController::class, 'applications'])->name('applications');

    // Promena statusa prijave
    Route::patch('/application/{application}/status', [AdminController::class, 'changeStatus'])
        ->name('application.changeStatus');
    Route::get('applications/{application}/review', [AdminController::class, 'reviewApplication'])->name('application.review');

    Route::get('/application/{application}/document/{document}', [AdminController::class, 'showDocument'])->name('application.document');

    // Toggle aktivnost fakulteta
    Route::patch('/faculty/{faculty}/toggle', [AdminController::class, 'toggleFacultyActive'])
        ->name('faculty.toggle');

    // Toggle aktivnost departmana
    Route::patch('/department/{department}/toggle', [AdminController::class, 'toggleDepartmentActive'])
        ->name('department.toggle');

    Route::get('/applications/export', [AdminController::class, 'exportApplications'])
    ->name('applications.export');

});


require __DIR__.'/auth.php';
