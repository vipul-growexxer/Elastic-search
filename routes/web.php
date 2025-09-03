<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ElasticController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/elastic/create-index', [ElasticController::class, 'createIndex']);
Route::get('/elastic/add-doc', [ElasticController::class, 'addDocument']);
Route::get('/elastic/search', [ElasticController::class, 'search']);
