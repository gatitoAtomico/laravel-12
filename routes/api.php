<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Simple GET request
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
        'timestamp' => now(),
        'status' => 'success'
    ]);
});

// GET request with URL parameter
Route::get('/user/{id}', function ($id) {
    return response()->json([
        'user' => [
            'id' => $id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]
    ]);
});

// POST request - receive data
Route::post('/users', function (Request $request) {
    return response()->json([
        'message' => 'User created successfully!',
        'data' => [
            'name' => $request->name,
            'email' => $request->email,
            'received_at' => now()
        ]
    ], 201);
});

// GET request - return a list
Route::get('/posts', function () {
    return response()->json([
        'posts' => [
            ['id' => 1, 'title' => 'First Post', 'content' => 'Content of first post'],
            ['id' => 2, 'title' => 'Second Post', 'content' => 'Content of second post'],
            ['id' => 3, 'title' => 'Third Post', 'content' => 'Content of third post'],
        ],
        'total' => 3
    ]);
});