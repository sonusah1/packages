<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['namespace'=>'Vianet\Events\Http\Controllers'],function(){

    Route::get('event', 'EventController@index')->name('event');
    
    Route::post('event','EventController@send');
});
