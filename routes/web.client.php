<?php

declare(strict_types=1);

use App\Http\Controllers\Client\CompanyController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\MessageController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\TopicController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name(
        'dashboard',
    );
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name(
        'profile.edit',
    );
    Route::patch('/profile', [ProfileController::class, 'update'])->name(
        'profile.update',
    );
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name(
        'profile.destroy',
    );

    // ------------ Topics ------------//
    // Route Names: topics.*
    Route::get('/topics/{topic}/delete', [TopicController::class, 'delete'])
        ->name('topics.delete-confirm')
        ->missing(fn () => redirect()
            ->route('topics.index')
            ->with('error', 'Topic not found.'));

    Route::resource('topics', TopicController::class);

    // ------------ Messages ------------//
    // Route Names: messages.*
    Route::get('/messages/{message}/delete', [
        MessageController::class,
        'delete',
    ])
        ->name('messages.delete-confirm')
        ->missing(fn () => redirect()
            ->route('messages.index')
            ->with('error', 'Message not found.'));

    Route::resource('messages', MessageController::class);

    // ------------ Companies ------------//
    // Route Names: companies.*
    Route::get('/companies/{company}/delete', [
        CompanyController::class,
        'delete',
    ])
        ->name('companies.delete-confirm')
        ->missing(fn () => redirect()
            ->route('companies.index')
            ->with('error', 'Company not found.'));

    Route::resource('companies', CompanyController::class);

    // ------------ Contacts ------------//
    // Show all contacts
    Route::get('/contacts', [ContactController::class, 'index'])->name(
        'contacts.index',
    );

    // Show all archived contacts
    Route::get('/contacts/archived', [
        ContactController::class,
        'archived',
    ])->name('contacts.archived');

    // Restore a contact
    Route::put('/contacts/restore/{contact}', [
        ContactController::class,
        'restore',
    ])->name('contacts.restore');

    // Show new contact form
    Route::get('/contacts/create', [ContactController::class, 'create'])->name(
        'contacts.create',
    );

    // Create a new contact
    Route::post('/contacts', [ContactController::class, 'store'])->name(
        'contacts.store',
    );

    // Show edit contact form
    Route::get('/contacts/{contact}/edit', [
        ContactController::class,
        'edit',
    ])->name('contacts.edit');

    // Show delete contact confirmation form
    Route::get('/contacts/{contact}/delete', [
        ContactController::class,
        'delete',
    ])
        ->name('contacts.delete-confirm')
        ->missing(
            fn () => redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.'),
        );

    // Archive a contact
    Route::delete('/contacts/{contact}/archive', [
        ContactController::class,
        'archive',
    ])->name('contacts.archive');

    // Show a contact
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name(
        'contacts.show',
    );

    // Update a contact
    Route::put('/contacts/{contact}', [
        ContactController::class,
        'update',
    ])->name('contacts.update');

    // Delete a contact
    Route::delete('/contacts/{contact}', [
        ContactController::class,
        'destroy',
    ])->name('contacts.destroy');
});
