<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\MessageController;

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/user/public-key', [UserController::class,'storePublicKey']);
    Route::get('/user/{id}/public-key', [UserController::class,'getPublicKey']);
    Route::post('/messages', [MessageController::class,'store']);
    Route::get('/messages/inbox', [MessageController::class,'inbox']);
});
