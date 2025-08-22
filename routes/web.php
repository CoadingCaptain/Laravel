<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

// 1st URL
Route::get("/demo1", [DemoController::class, "Demo1"]);

// 2nd Redirect
Route::get("/demo2", [DemoController::class, "Demo2"]);
Route::get("/demo3", [DemoController::class, "Demo3"]);

// 3rd see picture
Route::get("/demo4", [DemoController::class, "Demo4"]);

// 4th file download
Route::get("/demo5", [DemoController::class, "Demo5"]);

// 5th URL Passing
Route::get("/demo6/{name}/{city}/{code}", [DemoController::class, "Demo6"]);

// 6th Body Passing
Route::get("/demo7", [DemoController::class, "Demo7"]);

// 7th Pick Whichever one
Route::get("/demo8", [DemoController::class, "Demo8"]);

// 8th Header
Route::get("/demo9", [DemoController::class, "Demo9"]);

// 9th Header Whichever one
Route::get("/demo10", [DemoController::class, "Demo10"]);

// 10th Query Passing
Route::get("/demo11", [DemoController::class, "Demo11"]);
