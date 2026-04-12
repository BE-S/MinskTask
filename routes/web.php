<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Task\TaskController;

Route::resources([
    "task" => TaskController::class,
]);

Route::get("search", [TaskController::class, "search"])->name("task.search");

Route::get('/', function () {
    return view('welcome');
});
