<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
});
Route::get('/', [HomeController::class, 'index']);

Route::get('/about-us', function () {
    return view('pages.about-us');
})->name('about');

Route::get('/services', function () {
    return view('pages.services');
})->name('services');

Route::get('/team', function () {
    return view('pages.team');
})->name('team');

Route::get('/cpa-partnership', function () {
    return view('pages.cpa-partnership');
})->name('cpa.partnership');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/faqs', function () {
    return view('pages.faqs');
})->name('faqs');

Route::get('/case_study', function () {
    return view('pages.case-study');
})->name('case study');

Route::get('/operation', function () {
    return view('pages.operation');
})->name('operation');

Route::get('/industry', function () {
    return view('pages.industry');
})->name('industry');


Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy.policy');


Route::post('/contact-submit', [ContactController::class,'store'])->name('contact.submit');
