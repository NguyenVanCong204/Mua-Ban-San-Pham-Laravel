<?php

use App\Http\Controllers\TestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['middleware'=>['auth:sanctum']],function(){
    Route::get('/product',[TestController::class, 'getProduct']);
});
Route::get('/blog',[TestController::class, 'getBlog']);
Route::get('/country',[TestController::class, 'getCountry']);
Route::post('/login',[TestController::class, 'login']);
Route::post('/register',[TestController::class, 'register']);
