<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\StatusController;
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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::group(['prefix' => '/auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::get('user', [AuthController::class, 'user'])->middleware('auth:api');
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('remember-password ', [AuthController::class, 'rememberPassword']);
    Route::put('reset-password', [AuthController::class, 'resetPassword']);
});

Route::apiResource('/pedidos', PedidoController::class);
Route::get('/status', [StatusController::class, 'index']);
