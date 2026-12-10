<?php

use App\Http\Controllers\Api\NoteApiController;
use Illuminate\Support\Facades\Route;

Route::get('/notes', [NoteApiController::class, 'index']);
Route::post('/notes', [NoteApiController::class, 'store']);
Route::put('/notes/{note}', [NoteApiController::class, 'update']);
