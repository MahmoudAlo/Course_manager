<?php


use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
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
Route::middleware('role:admin')->group(function(){
    //*---------------------------------------course-----------------------------------------
    Route::post('course',[CourseController::class,'store']);
    Route::put('course',[CourseController::class,'update']);
    Route::get('course',[CourseController::class,'index']);
    Route::get('course',[CourseController::class,'show']);
    Route::delete('course/{id}',[CourseController::class,'destroy']);
    //*--------------------------------------------------------------------------------------

});
Route::middleware('role:teacher')->group(function(){



});


});