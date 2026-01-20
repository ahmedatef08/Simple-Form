<?php

use App\Http\Controllers\IdeaController;
use App\Models\Idea;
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

Route::get('/',[IdeaController::class,'index']);
Route::Post('/ideas',[IdeaController::class,'store']);
Route::get('/index',[IdeaController::class,'show']);
Route::get('/edit/{idea}/update',[IdeaController::class,'edit']);
Route::patch('/ideas/{idea}',[IdeaController::class,'update']);
Route::delete('/ideas/{idea}',[IdeaController::class,'destroy']);
