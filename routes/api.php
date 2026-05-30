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

Route::prefix('course')->group(function(){

    Route::put('/{id}',[CourseController::class,'update']);
    Route::get('',[CourseController::class,'index']);
    Route::get('/{id}',[CourseController::class,'show']);
    Route::delete('/{id}',[CourseController::class,'destroy']);

});
Route::prefix('user')->group(function(){

    Route::delete('/{id}',[UserController::class,'destroy']);
    Route::put('/{id}',[UserController::class, 'update']);
    Route::get('/{id}',[UserController::class, 'showUserData']);
    Route::get('',[UserController::class, 'showAllUsers']);
    Route::put('/{id}/role',[UserController::class, 'changeRole']);

});




    
});

Route::middleware('role:teacher')->group(function(){
    Route::post('course',[CourseController::class,'store']);
    Route::get('course',[CourseController::class,'getMyCourses']);
    Route::delete('course/{id}',[CourseController::class,'deleteMyCourse']);
    Route::put('course/{id}',[CourseController::class,'updateMyCourse']);
});

Route::middleware('role:student')->group(function(){



});


});