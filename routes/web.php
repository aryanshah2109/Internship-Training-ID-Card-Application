<?php

use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\StudentPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentPortalController::class, 'login'])->name('login');
Route::post('/login', [StudentPortalController::class, 'signIn'])->name('login.submit');
Route::post('/logout', [StudentPortalController::class, 'logout'])->name('logout');

Route::middleware('student.demo')
    ->prefix('student')
    ->name('student.')
    ->group(function (): void {
        Route::get('/', [StudentPortalController::class, 'home'])->name('home');
        Route::get('/my-id', [StudentPortalController::class, 'myId'])->name('my-id');
        Route::get('/application/{section?}', [StudentPortalController::class, 'application'])
            ->where('section', 'apply|modify|status')
            ->name('application');
        Route::post('/application/{requestType}', [StudentPortalController::class, 'submitApplication'])
            ->where('requestType', 'new|modification')
            ->name('requests.store');
    });

Route::middleware('admin.demo')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminPortalController::class, 'home'])->name('home');
        Route::get('/ids', [AdminPortalController::class, 'cards'])->name('cards.index');
        Route::get('/ids/{cardId}', [AdminPortalController::class, 'card'])
            ->whereNumber('cardId')
            ->name('cards.show');
        Route::get('/requests', [AdminPortalController::class, 'requests'])
            ->name('requests.index');
        Route::get('/requests/{requestId}', [AdminPortalController::class, 'reviewRequest'])
            ->whereNumber('requestId')
            ->name('requests.show');
        Route::post('/requests/{requestId}/approve', [AdminPortalController::class, 'approveRequest'])
            ->whereNumber('requestId')
            ->name('requests.approve');
        Route::post('/requests/{requestId}/reject', [AdminPortalController::class, 'rejectRequest'])
            ->whereNumber('requestId')
            ->name('requests.reject');
        Route::get('/documents/{documentId}/download', [AdminPortalController::class, 'downloadDocument'])
            ->whereNumber('documentId')
            ->name('documents.download');
    });
