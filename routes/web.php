<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Multi-Page Routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/projects', [PublicController::class, 'projects'])->name('projects.index');
Route::get('/tasks', [PublicController::class, 'tasks'])->name('tasks.index');
Route::get('/team', [PublicController::class, 'team'])->name('team.index');
Route::get('/vendor', [PublicController::class, 'vendor'])->name('vendor.index');
Route::get('/support', [PublicController::class, 'support'])->name('support.index');

// Public Form & API Actions
Route::post('/vendor-apply', [PublicController::class, 'storeVendor'])->name('vendor.store');
Route::get('/vendor-status', [PublicController::class, 'checkVendorStatus'])->name('vendor.status');
Route::post('/query-submit', [PublicController::class, 'storeQuery'])->name('query.store');
Route::post('/feedback-submit', [PublicController::class, 'storeFeedback'])->name('feedback.store');
Route::post('/subscribe-updates', [PublicController::class, 'storeSubscribe'])->name('subscribe.store');

// Media Route (serves from Img/ or public/img/)
Route::get('/media/{filename}', [PublicController::class, 'media'])->name('media.show');

// Hidden Admin Panel Routes (Only accessible directly via /admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Projects
    Route::post('/projects', [AdminController::class, 'storeProject'])->name('projects.store');
    Route::put('/projects/{project}', [AdminController::class, 'updateProject'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminController::class, 'deleteProject'])->name('projects.delete');

    // Upcoming Tasks
    Route::post('/tasks', [AdminController::class, 'storeTask'])->name('tasks.store');
    Route::put('/tasks/{task}', [AdminController::class, 'updateTask'])->name('tasks.update');
    Route::delete('/tasks/{task}', [AdminController::class, 'deleteTask'])->name('tasks.delete');

    // Team & Trusted Team
    Route::post('/team', [AdminController::class, 'storeTeam'])->name('team.store');
    Route::delete('/team/{team}', [AdminController::class, 'deleteTeam'])->name('team.delete');

    // Vendors
    Route::put('/vendors/{vendor}', [AdminController::class, 'updateVendor'])->name('vendors.update');
    Route::delete('/vendors/{vendor}', [AdminController::class, 'deleteVendor'])->name('vendors.delete');

    // Queries
    Route::put('/queries/{query}', [AdminController::class, 'answerQuery'])->name('queries.answer');
    Route::delete('/queries/{query}', [AdminController::class, 'deleteQuery'])->name('queries.delete');

    // Feedbacks
    Route::post('/feedbacks/{feedback}/toggle', [AdminController::class, 'toggleFeedback'])->name('feedbacks.toggle');
    Route::delete('/feedbacks/{feedback}', [AdminController::class, 'deleteFeedback'])->name('feedbacks.delete');

    // Subscribers
    Route::delete('/subscribers/{subscriber}', [AdminController::class, 'deleteSubscriber'])->name('subscribers.delete');
    Route::get('/subscribers/export', [AdminController::class, 'exportSubscribers'])->name('subscribers.export');

    // Site Settings & Google Sheet Sync
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/sync-google-sheet', [AdminController::class, 'syncGoogleSheet'])->name('sync.sheet');
});
