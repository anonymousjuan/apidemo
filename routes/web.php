<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/a', function () {
    return view('apiui.index');
});

Route::post('/students/delete', [ApiController::class, 'deleteById'])->name('students.delete');

// LED control routes
Route::post('/api/led', function (\Illuminate\Http\Request $request) {
    session(['led_state' => $request->state]);
    return back();
})->name('led.control');

Route::get('/api/led/current', function () {
    return session('led_state', 'off');
});
