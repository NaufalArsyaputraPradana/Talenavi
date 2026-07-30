<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/todos', function () {
    return view('todos.index');
});

Route::get('/todos/create', function () {
    return view('todos.create');
});

Route::get('/todos/{id}/edit', function ($id) {
    return view('todos.edit', ['id' => $id]);
});