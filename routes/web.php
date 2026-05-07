<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/',[Controller::class,'index']);
Route::get('/statistique',[Controller::class,'statistique']);

Route::get('/recherche',[Controller::class,'recherche']);
Route::get('/recherche1',[Controller::class,'recherche1']);
Route::get('/valider',[Controller::class,'valider']);

Route::post('/enregistrerImage',[Controller::class,'enregistrerImage']);


Route::get('/acces',[Controller::class,'acces']);
Route::get('/verifierEmail',[Controller::class,'verifierEmail']);

Route::post('/envois',[Controller::class,'envois']);
Route::get('/eaZnrZERgistrDZFnoHveuNjbhsdNhcfdjfdhfyJpdiI6IlphbVJMdmtDU0d0blpFRzlmYTFPUmc9PSIsInZhbHVlIjoiY3p5c2ZhRkwvYWx6cGVMc2lYQW0zM1ZXYXArdHlpeXpPMCtNNW1oaUJNWT0iLCJtYWMiOiI1ODViM2Q2M2NjNzhiNDFiMTBhNzVmNTczOTEyYTM5NDRiMWIzMzllMzBjOWRiZDAyYzljYTdiYzI1NWJmZGYyIiwidGFnIjoiIn0=',[Controller::class,'connexion'])->name("connexion");

Route::get('/users/load-more', [Controller::class, 'loadMoreUsers'])->name('users.loadMore');
Route::get('/users/search', [Controller::class, 'searchUsers'])->name('users.search');



Route::post('/users/recover-identifier', [UserController::class, 'recoverIdentifier'])
    ->name('users.recoverIdentifier');

Route::post('/users/recover-phone-hint', [UserController::class, 'recoverPhoneHint'])
    ->name('users.recoverPhoneHint');