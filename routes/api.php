<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

Route::get('/{ibge}/{data}', [ApiController::class, 'getFeriado']);


Route::post('/{ibge}/{data}', [ApiController::class, 'sendFeriado']);


Route::post('/nacional', [ApiController::class, 'sendNacional']);

Route::delete('/feriados/{id}', [ApiController::class, 'deleteFeriado']);