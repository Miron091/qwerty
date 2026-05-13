<?php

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

////Route::apiResource('/students', \App\Http\Controllers\API\StudentController::class);
//Route::middleware('auth.sanctum')->group(function(){
//    Route::get('/students',[\App\Http\Controllers\API\StudentController::class,'index']);
//    Route::get('/students/{id}', [\App\Http\Controllers\API\StudentController::class, 'show']);
//    Route::post('/students',[\App\Http\Controllers\API\StudentController::class,'store']);
//    Route::put('/students/{id}',[\App\Http\Controllers\API\StudentController::class,'update']);
//    Route::delete('/students/{id}', [\App\Http\Controllers\API\StudentController::class,'destroy']);
//});

Route::get('/students',[\App\Http\Controllers\API\StudentController::class,'index']);
Route::get('/students/{id}', [\App\Http\Controllers\API\StudentController::class, 'show']);
Route::post('/students',[\App\Http\Controllers\API\StudentController::class,'store']);
Route::put('/students/{id}',[\App\Http\Controllers\API\StudentController::class,'update']);
Route::delete('/students/{id}', [\App\Http\Controllers\API\StudentController::class,'destroy']);

//Route::middleware('auth:sanctum')->post('/generate-key',[\App\Http\Controllers\ApiKeyController::class,'generate']);
Route::get('/generate-key',[\App\Http\Controllers\ApiKeyController::class,'generate']);
//http://127.0.0.1:8000/api/students


//http://127.0.0.1:8000/api/students/число


//http://127.0.0.1:8000/api/students

//Route::get('/createStudent', [\App\Http\Controllers\API\StudentController::class,'create']);


