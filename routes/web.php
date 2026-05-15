<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect()->route('calculate.form');
});

Route::get('/calculate', function () {
    return view('calculate.form');
})->name('calculate.form');

Route::post('/calculate', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'wage' => 'required|numeric|min:0',
        'hours' => 'required|integer|min:0',
        'exemptions' => 'required|integer|min:0',
        'status' => 'required|string|min:1',
        'prevPay' => 'required|numeric|min:0',
    ]);

    return redirect()->route('calculate.result')->with('data', $validated);
})->name('calculate.submit');

Route::get('/result', function () {
    $data = session('data');

    return view('calculate.result', compact('data'));
})->name('calculate.result');
