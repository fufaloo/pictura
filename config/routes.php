<?php

use App\Controllers\Admin\ReportsController;
use App\Controllers\LoginController;
use App\Controllers\PostController;
use App\Controllers\ProfileController;
use App\Controllers\UploadController;
use App\Controllers\WelcomeController;
use App\Controllers\RegisterController;
use App\Controllers\HomeController;
use App\Kernel\Router\Route;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;

return [
    Route::get('/', [WelcomeController::class, 'index'], [GuestMiddleware::class]),
    Route::get('/welcome', [WelcomeController::class, 'index'], [GuestMiddleware::class]),
    Route::get('/login', [LoginController::class, 'index'], [GuestMiddleware::class]),
    Route::post('/login', [LoginController::class, 'login']),
    Route::post('/logout', [LoginController::class, 'logout']),
    Route::get('/register', [RegisterController::class, 'index'], [GuestMiddleware::class]),
    Route::post('/register', [RegisterController::class, 'register']),

    Route::get('/home', [HomeController::class, 'index']),
    Route::get('/tag', [HomeController::class, 'getTags']),

    Route::get('/upload', [UploadController::class, 'index'], [AuthMiddleware::class]),
    Route::post('/upload', [UploadController::class, 'upload']),

    Route::get('/post', [PostController::class, 'index']),
    Route::post('/like', [PostController::class, 'toggleLike']),
    Route::post('/comment', [PostController::class, 'handleComment']),
    Route::post('/report', [PostController::class, 'handleReport']),


    Route::get('/profile', [ProfileController::class, 'index']),
    Route::post('/profile', [ProfileController::class, 'update']),
    Route::post('/post/delete', [PostController::class, 'delete']),

    Route::get('/admin', [ReportsController::class, 'index'], [AdminMiddleware::class]),
    Route::get('/admin/', [ReportsController::class, 'index'], [AdminMiddleware::class]),
    Route::get('/admin/reports', [ReportsController::class, 'index'], [AdminMiddleware::class]),
    Route::get('/admin/reports/get', [ReportsController::class, 'display']),
    Route::post('/admin/reports/action', [ReportsController::class, 'executeAction']),

];

?>