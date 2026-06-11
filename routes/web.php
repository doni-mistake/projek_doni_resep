<?php

use App\Models\Kategori;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home', ['title' => 'Halaman Home Page']);
});

Route::get('about', function () {
    return view('about', ['title' => 'Halaman About Page', 'nama' => 'Doni']);
});

Route::get('contact', function () {
    return view('contact', ['title' => 'Halaman Contact Page']);
});

Route::get('resep', function () {
    return view('reseps', [
        'title' => 'Direktori Resep Makanan',
        'reseps' => Resep::filter(request(['search', 'kategori', 'author']))
            ->latest()
            ->paginate(6)
            ->withQueryString()
    ]);
});

Route::get('/resep/{resep:slug}', function (Resep $resep) {
    return view('resep', ['title' => 'Detail Resep Makanan', 'resep' => $resep]); 
});

Route::get('/chef/{user:username}', function (User $user) {
    return view('reseps', [
        'title' => 'Resep Oleh Chef: ' . $user->name,
        'reseps' => $user->reseps()->paginate(6)->withQueryString()
    ]);
});

Route::get('/kategori/{kategori:slug}', function (Kategori $kategori) {
    return view('reseps', [
        'title' => 'Kategori: ' . $kategori->name,
        'reseps' => $kategori->reseps()->paginate(10)->withQueryString()
    ]);
});
