<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::get('/eventos', function () {
    return Inertia::render('Eventos/Eventos');
})->name('eventos');

Route::get('/eventos/conecta-talk', function () {
    return Inertia::render('Eventos/ConectaTalk');
})->name('eventos.conectatalk');

Route::get('/eventos/tech-week', function () {
    return Inertia::render('Eventos/TechWeek');
})->name('eventos.techweek');

Route::get('/eventos/startup-garage', function () {
    return Inertia::render('Eventos/StartupGarage');
})->name('eventos.startupgarage');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
