<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Task\TaskController;

Route::resources([
    "task" => TaskController::class,
]);
