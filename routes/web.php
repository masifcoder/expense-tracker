<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;




// guest routes
Route::middleware("guest")->group(function(){

    // show register and login forms
    Route::get("/register", [AuthController::class, "register_form"])->name("show_register_form");
    Route::get("/login", [AuthController::class, "login_form"])->name("show_login_form");

    // register a  user route
    Route::post("/register", [AuthController::class, "register"])->name("register_user");
    Route::post("/login", [AuthController::class, "login"])->name("login_user");

});