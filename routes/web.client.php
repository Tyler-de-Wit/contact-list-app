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
    // Route Names: admin.topics.*
    // Show edit topic form
    Route::get('/topics/{topic}/edit', [TopicController::class, 'edit'])
        ->name('topics.edit')
        ->missing(
            fn () => redirect()
                ->route('topics.index')
                ->with('error', 'Topic not found.'),
        );

    // Show delete topic confirmation form
    Route::get('/topics/{topic}/delete', [TopicController::class, 'delete'])
        ->name('topics.delete-confirm')
        ->missing(
            fn () => redirect()
                ->route('topics.index')
                ->with('error', 'Topic not found.'),
        );

    // Delete a topic
    Route::delete('/topics/{topic}', [TopicController::class, 'destroy'])
        ->name('topics.destroy')
        ->missing(
            fn () => redirect()
                ->route('topics.index')
                ->with('error', 'Topic not found.'),
        );

    Route::resource('topics', TopicController::class)->except([
        'edit',
        'destroy',
    ]);

    // ------------ Messages ------------//
    // Route Names: admin.messages.*
    // Show edit message form
    Route::get('/messages/{message}/edit', [MessageController::class, 'edit'])
        ->name('messages.edit')
        ->missing(
            fn () => redirect()
                ->route('messages.index')
                ->with('error', 'Message not found.'),
        );

    // Show delete message confirmation form
    Route::get('/messages/{message}/delete', [
        MessageController::class,
        'delete',
    ])
        ->name('messages.delete-confirm')
        ->missing(
            fn () => redirect()
                ->route('messages.index')
                ->with('error', 'Message not found.'),
        );

    // Delete a message
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])
        ->name('messages.destroy')
        ->missing(
            fn () => redirect()
                ->route('messages.index')
                ->with('error', 'Message not found.'),
        );

    Route::resource('messages', MessageController::class)->except([
        'edit',
        'destroy',
    ]);

    // ------------ Companies ------------//
    // Route Names: admin.companies.*
    // Show edit company form
    Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])
        ->name('companies.edit')
        ->missing(
            fn () => redirect()
                ->route('companies.index')
                ->with('error', 'Company not found.'),
        );

    // Show delete company confirmation form
    Route::get('/companies/{company}/delete', [
        CompanyController::class,
        'delete',
    ])
        ->name('companies.delete-confirm')
        ->missing(
            fn () => redirect()
                ->route('companies.index')
                ->with('error', 'Company not found.'),
        );

    // Delete a company
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])
        ->name('companies.destroy')
        ->missing(
            fn () => redirect()
                ->route('companies.index')
                ->with('error', 'Company not found.'),
        );

    Route::resource('companies', CompanyController::class)->except([
        'edit',
        'destroy',
    ]);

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
    Route::get('/contacts/{contact}/edit', [ContactController::class, 'edit'])
        ->name('contacts.edit')
        ->missing(
            fn () => redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.'),
        );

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
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])
        ->name('contacts.destroy')
        ->missing(
            fn () => redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.'),
        );
});
