<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/programm', [PageController::class, 'events'])->name('events');
Route::get('/programm/{id}', [PageController::class, 'event'])->where('id', '[0-9]+|psynight-vii|club-calendar-[0-9]{4}-[0-9]{2}-[0-9]{2}')->name('event');
Route::get('/newsletter', [\App\Http\Controllers\NewsletterController::class, 'show'])->name('newsletter');
Route::post('/newsletter', [\App\Http\Controllers\NewsletterController::class, 'submit'])->name('newsletter.submit');
Route::view('/club', 'club')->name('club');
Route::view('/awareness', 'awareness')->name('awareness');
Route::view('/getraenke', 'drinks')->name('drinks');
Route::view('/technik', 'technical-infrastructure')->name('technical-infrastructure');
Route::view('/brandschutz', 'fire-safety')->name('fire-safety');
Route::view('/mieten', 'hire')->name('hire');
Route::view('/anfahrt/karte', 'arrival-map')->name('arrival-map');
Route::view('/fahrplan/friesenplatz', 'departures')->name('departures');
Route::get('/kontakt', [ContactController::class, 'show'])->name('contact');
Route::post('/kontakt', [ContactController::class, 'submit'])->name('contact.submit');
Route::view('/impressum', 'legal.imprint')->name('imprint');
Route::view('/agb', 'legal.terms')->name('terms');
Route::view('/datenschutz', 'legal.privacy')->name('privacy');

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
