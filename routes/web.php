<?php

use Illuminate\Support\Facades\Route;

use App\Models\Berita;

Route::get('/', function () {
    $beritas = Berita::latest()->take(3)->get();
    return view('welcome', compact('beritas'));
});