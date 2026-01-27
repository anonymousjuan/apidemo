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

Route::get('/api/led/current', function () {
    // Read from session (set by browser buttons)
    return session('led_state', 'off'); // default off
});

// Browser buttons to set LED state
Route::post('/api/led', function (\Illuminate\Http\Request $request) {
    session(['led_state' => $request->state]); // "on" or "off"
    return back();
})->name('led.control');
