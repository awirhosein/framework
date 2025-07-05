<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use App\Http\Middlewares\AuthMiddleware;


router()->get('/', [SiteController::class, 'home']);
router()->get('/contact', [SiteController::class, 'contact']);
router()->post('/contact', [SiteController::class, 'handleContact']);

// Auth
router()->get('/register', [AuthController::class, 'register']);
router()->post('/register', [AuthController::class, 'handleRegister']);
router()->get('/login', [AuthController::class, 'login']);
router()->post('/login', [AuthController::class, 'handleLogin']);
router()->get('/logout', [AuthController::class, 'logout']);

router()->middleware(AuthMiddleware::class)->get('/profile', [AuthController::class, 'profile']);
