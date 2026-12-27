<?php

use Illuminate\Support\Facades\Route;
use App\Models\Idea;

// Index
Route::get('/ideas', function () {
    $ideas = Idea::all();


    return view('ideas.index', [ // tambe es pot amb ideas/index
        'ideas' => $ideas
    ]);
});

// show
Route::get('/ideas/{idea}', function (Idea $idea) { // agafara la "idea" de la BBDD amb l'id que es passa per la url
    /* // el get es '/ideas/{id}, function ($id)'
    $idea = Idea::find($id); // si no ho troba dona null

    if (is_null($idea)) {
        abort(404);
    }
    */
//    $idea = Idea::findOrFail($id); // el mateix que el bloc anterior pero en una linia, si no troba l'id aborta retornant un 404

    return view('ideas.show', [
        'idea' => $idea
    ]);
});

// edit
Route::get('/ideas/{idea}/edit', function (Idea $idea) { // agafara la "idea" de la BBDD amb l'id que es passa per la url

    return view('ideas.edit', [
        'idea' => $idea
    ]);
});

// update
Route::patch('/ideas/{idea}', function (Idea $idea) { // agafara la "idea" de la BBDD amb l'id que es passa per la url

    $idea->update([
        'description' => request('description'),
    ]);

    return redirect('/ideas/' . $idea->id); // o també "ideas/{$idea->id}"
});

// store
Route::post('/ideas', function () {

    Idea::create([
        'description' => request("description"),
        'state' => 'pending',
    ]);

    return redirect('/ideas');
});


// destroy
Route::delete('/ideas/{idea}', function (Idea $idea) {

    $idea->delete();
    return redirect('/ideas');
});
