<?php
use App\Http\Controllers\WeatherController;

Route::get('/weatherforecast', [WeatherController::class, 'getWeather']);
