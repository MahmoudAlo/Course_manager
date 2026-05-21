<?php


use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);


Route::middleware('auth:sanctum')->group(function () {
Route::post('logout',[UserController::class,'logout']);

Route::post('cousre',[CourseController::class,'store']);
Route::put('cousre',[CourseController::class,'update']);
Route::get('cousre',[CourseController::class,'index']);
Route::get('cousre',[CourseController::class,'show']);
Route::delete('cousre',[CourseController::class,'destroy']);
});