<?php

use Illuminate\Support\Facades\Route;
// igual que el següent bloc, però sense valor per defecte.
/*
Route::view('/', 'welcome', [
    'greeting' => 'Hello',
    'person' => request('person'),
]);
*/
Route::get('/', function () {
    return view('welcome', [
        'greeting' => 'Hello',
        'person' => request('person', 'World'),
    ]);
});
//Route::view('/about', 'about');
//Route::view('/contact', 'contact');
