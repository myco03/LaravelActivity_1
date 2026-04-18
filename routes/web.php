<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $profiles = session('profiles', []);
    return view('profile', compact('profiles'));
});

Route::post('/save', function (Request $request) {
    $profiles = session('profiles', []);

    $profiles[] = [
        'name'    => $request->name,
        'age'     => $request->age,
        'program' => $request->program,
        'email'   => $request->email,
        'gender'  => $request->gender,
        'hobbies' => $request->hobbies ?? [],
        'bio'     => $request->bio,
    ];

    session(['profiles' => $profiles]);
    return redirect('/');
});

Route::post('/delete/{index}', function ($index) {
    $profiles = session('profiles', []);
    if (isset($profiles[$index])) {
        unset($profiles[$index]);
        session(['profiles' => array_values($profiles)]);
    }
    return redirect('/');
});
