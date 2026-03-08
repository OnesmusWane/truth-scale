<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pages\HomePageController;
use App\Http\Controllers\Pages\EquipmentsController;
use App\Http\Controllers\Pages\ReviewsPageController;
use App\Http\Controllers\Pages\GuidesPageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/", [HomePageController::class, "homePageContent"])->name("index");
Route::get("/equipments", [EquipmentsController::class, "equipmentsPageContents"])->name("equipments");
Route::get("/reviews", [ReviewsPageController::class, "reviewsPageContents"])->name("reviews");
Route::get("/guides", [GuidesPageController::class, "guidesPageContent"])->name("guides");

