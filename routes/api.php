<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JournalistController;
use App\Http\Controllers\JournalistLinkController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ScheduleController;


Route::apiResource('journalists', JournalistController::class);
Route::apiResource('journalist-links', JournalistLinkController::class);
Route::apiResource('posts', PostController::class);
Route::apiResource('schedules', ScheduleController::class);
Route::get('schedules/{id}', [ScheduleController::class, 'show']);
