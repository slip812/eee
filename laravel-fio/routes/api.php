<?php

use App\Http\Controllers\Api\FioController;
use Illuminate\Support\Facades\Route;

// GET /api/fio?fio=...  — запрос без тела
Route::get('/fio', [FioController::class, 'show']);

// POST /api/fio  {"fio": "..."} — запрос с телом и валидацией
Route::post('/fio', [FioController::class, 'store']);
