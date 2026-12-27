<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ideas = session()->get('ideas', []);

//    dd($ideas); // per comprovar/provar si hi ha ideas a l'array

    return view('ideas', [
        'ideas' => $ideas
    ]);
});

Route::post('/ideas', function () {
//    dd(request()->all()); // per comprovar/veure totes les dades que ha enviat el formulari
    $idea = request("idea"); // per "recuperar"/agafar la "idea"(string) que ha enviat l'usuari
//    $idea = \Illuminate\Support\Facades\Request::input('idea'); // una altra opció per agafar l'string

    session()->push('ideas', $idea); // afegeix la idea (string) a l'array "ideas" de la sessió

    return redirect('/'); // després de guardar-ho redirigeix al home
});


//Route::post('/ideas', function (Request $request) {
//    $request->idea;
//});

// temporal:
Route::get('/delete-ideas', function () {
    session()->forget('ideas');
    return redirect('/');
});
