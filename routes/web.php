<?php

use App\Controllers\AuthController;
use App\Controllers\SiteController;


router()->get('/', [SiteController::class, 'home']);
router()->get('/contact', [SiteController::class, 'contact']);
router()->post('/contact', [SiteController::class, 'handleContact']);

// Auth
router()->get('/register', [AuthController::class, 'register']);
router()->post('/register', [AuthController::class, 'handleRegister']);
router()->get('/login', [AuthController::class, 'login']);
router()->post('/login', [AuthController::class, 'handleLogin']);
