<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SoundEventController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware("auth")->group(function(){
    Route::view('/welcome', 'welcome')->name("welcome");
});

Route::get('/', function () {
    return view('Landing');
})->name("Landing");

Route::get("/Signup", [AuthController::class, "Signup"])->name("Signup");
Route::post("/Signup", [AuthController::class, "SignupPost"])->name("Singup.Post");


Route::get("/login", [AuthController::class, "login"])->name("login");
Route::post('/login', [AuthController::class, 'loginPost'])->name("login.Post");

Route::post('/logout', function () {
    Auth::logout();
    return redirect(route("Landing"))->with("success", "Logged out successfully");
})->name("logout");

Route::get('/homepage', [SoundEventController::class, 'index'])->name("homepage");

Route::delete('/homepage/{id}', [SoundEventController::class, 'destroy'])->name('homepage.destroy');

Route::get('/homepage-edit', [SoundEventController::class, 'index2'])->name("homepage-edit");

Route::put('/homepage-edit/{id}', [SoundEventController::class, 'updateSubject'])->name('update.homepage-edit');




