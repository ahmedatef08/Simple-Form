<?php

use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\RegisterController;
use App\Models\Idea;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/about',function(){
//     return "This is the about page.";
// });

// Route::get('/',function(){
//     return view('welcome', ['gate'=>[
//         'Lionel Messi',
//         'welocme to Amireca',
//         'welcome to los anglos',
//     ]]);
// });




Route::middleware('auth')->group(function () {
    Route::get('/', [IdeaController::class, 'index']);
    Route::resource('ideas', IdeaController::class);
    Route::delete('/logout',[LoginController::class,'destroy']);
});

Route::middleware('guest')->group(function () {
    Route::get('/register',[SignupController::class,'create']);
    Route::post('/register',[SignupController::class,'store']);

    Route::get('/login',[LoginController::class,'create']);
    Route::post('/login',[LoginController::class,'store']);
});


