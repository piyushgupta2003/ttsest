<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index');
});

Route::get('/teas', function () {
    $teas = [
        ["name" => "masala Chai", "id" => 1, "price" => 100],
        ["name" => "assam Chai", "id" => 2, "price" => 200],
        ["name" => "himachal Chai", "id" => 3, "price" => 500]
    ];
return view('teas.index', compact('teas'));
});

Route::get('/teas/{id}', function ($id) {
    $teas = [
        ["name" => "masala Chai", "id" => 1, "price" => 100],
        ["name" => "assam Chai", "id" => 2, "price" => 200],
        ["name" => "himachal Chai", "id" => 3, "price" => 500]
    ];
    $tea = collect($teas)->firstWhere('id', $id);

    if (!$tea) {
        abort(404);
    }

    return view('teas.teadetail', ['tea' => $tea]);
});
