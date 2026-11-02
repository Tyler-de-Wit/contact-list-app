<?php

declare(strict_types=1);

use App\Http\Controllers\Client\TopicController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(["auth", "verified"])->group(function (): void {
    Route::get("/dashboard", [DashboardController::class, "dashboard"])->name(
        "dashboard",
    );
});

Route::middleware("auth")->group(function (): void {
    Route::get("/profile", [ProfileController::class, "edit"])->name(
        "profile.edit",
    );
    Route::patch("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );
    Route::delete("/profile", [ProfileController::class, "destroy"])->name(
        "profile.destroy",
    );
    Route::get("/topics", [TopicController::class, "index"])->name(
        "topics.index",
    );
    Route::get("/topics/create", [TopicController::class, "create"])->name(
        "topics.create",
    );
    Route::post("/topics", [TopicController::class, "store"])->name(
        "topics.store",
    );
    Route::get("/topics/{topic}", [TopicController::class, "show"])->name(
        "topics.show",
    );
    Route::get("/topics/{topic}/edit", [TopicController::class, "edit"])->name(
        "topics.edit",
    );
    Route::put("/topics/{topic}", [TopicController::class, "update"])->name(
        "topics.update",
    );
    Route::get("/topics/{topic}/delete", [
        TopicController::class,
        "delete",
    ])->name("topics.delete-confirm");

    Route::delete("/topics/{topic}", [TopicController::class, "destroy"])->name(
        "topics.destroy",
    );
});
