<?php

use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/documents');

Route::resource('documents', DocumentController::class)->except(['create', 'edit', 'update']);
Route::view('/chat', 'chat.index')->name('chat.index');
