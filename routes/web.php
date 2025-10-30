<?php

use App\Http\Controllers\AuthManager;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\users;
use App\Models\player;
use App\Http\Controllers\TestController;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("home");
Route::get('/api/players', function () {
    $data = player::all();
    return response()->json([
        "status"=>"success",
        "data"=>$data
    ],201);
})->name('/api/players');
Route::get('/api/players/{id}', function ($id) {
    $post = player::find($id);
    if($post){
        return response()->json([
        "status"=>"success",
        "data"=>$post
    ],201);
    }else{
        abort(404);
    }
});
Route::get('api/users', function () {
    $data = User::all();
    return response()->json([
        "status"=>"success",
        "data"=> $data
    ]);
})->name('api/users');
Route::get('/playerdata', function () {
    $posts = player::all();
    return view('gamesdata',["post"=>$posts]);
});
Route::get('gameplay/{player}', function(player $player)  {
    return view('gameplay',["post"=>$player]);
})->name('gameplay');


// Route::get('/login/test', function () {
//     return view('register');
// });
// Route::post('/register', [AuthManager::class,'register'])->name('register');
Route::get('/login', [AuthManager::class,'login'])->name('login');
Route::post('/login', [AuthManager::class,'loginPost'])->name('login.post');
Route::get('/players', [AuthManager::class,'index'])->name('index');

Route::get('/register', function () {
    return view("register");
});
Route::post('api/register',[PlayerController::class,'storeData'])->name('api/register');