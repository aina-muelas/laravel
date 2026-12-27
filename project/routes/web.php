<?php

use Illuminate\Support\Facades\Route;
use App\Models\Idea;

Route::get('/', function () {
//    $ideas = session()->get('ideas', []);

//    $ideas = DB::table('ideas')->get();

//    $idea = Idea::find(2);
//    $ideas = Idea::all();
//    $ideas = Idea::where('state', 'pending')->get();
    $ideas = Idea::query()
        ->when(request('state'), function ($query, $state) {
            $query->where('state', $state);
        })
        ->get();


    return view('ideas', [
        'ideas' => $ideas
    ]);
});

Route::post('/ideas', function () {

    Idea::create([
        'description' => request("idea"),
        'state' => 'pending',
    ]);

    return redirect('/');
});

// temporal:
Route::get('/delete-ideas', function () {
    session()->forget('ideas');
    return redirect('/');
});
