<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/documents');

Route::view('/documents', 'documents.index')->name('documents.index');
Route::view('/chat', 'chat.index')->name('chat.index');
