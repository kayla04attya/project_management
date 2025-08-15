<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\SkillController;
use App\Http\Controllers\Api\UserSkillController;
use Illuminate\Support\Facades\Route;

/* ---------- Public Auth ---------- */
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

/* ---------- Protected ---------- */
Route::middleware('auth:sanctum')->group(function () {
    /* Auth */
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get ('/me',     [AuthController::class, 'me']);

    /* Total user */
    Route::get('/users/count', [EmployeeController::class, 'count']);

    /* Edit profil sendiri */
    Route::get('/user/profile',    [EmployeeController::class, 'showProfile']);   
    Route::put('/user/profile',    [EmployeeController::class, 'updateProfile']); 

    /* CRUD Skill */
    Route::apiResource('skills', SkillController::class);
    // daftar & assign skill ke user
    Route::get ('/user-skills',  [UserSkillController::class,'index']); // tab 1
    Route::post('/user-skills',  [UserSkillController::class,'store']); // tab 2
    
});

Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});
