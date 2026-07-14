<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'paxstudio', 'as' => 'paxstudio.', 'middleware' => ['web', 'auth']], function () {
    Route::get('/check-latest/{flight_id}', 'DispatchController@checkLatest')->name('check_latest');
    Route::get('/', 'DispatchController@index')->name('index');
    Route::get('/loadsheet', 'DispatchController@loadsheet')->name('loadsheet');
    Route::get('/ofp/{id?}', 'DispatchController@ofp')->name('ofp')->where('id', '.*');
    
    // SimBrief Generation
    Route::post('/update-aircraft', 'DispatchController@updateAircraft')->name('updateAircraft');
    Route::post('/generate', 'DispatchController@generate')->name('generate');
    Route::post('/cancel', 'DispatchController@cancel')->name('cancel');
});

// Theme Compatibility Aliases
// These ensure that existing buttons in your theme (Azores Modern) don't crash the site
Route::group(['middleware' => ['web', 'auth']], function() {
    Route::get('/simbrief/generate', 'DispatchController@loadsheet')->name('frontend.simbrief.generate');
    Route::get('/simbrief', 'DispatchController@index')->name('frontend.simbrief.index');
});

// Admin Routes
Route::group([
    'prefix' => 'admin/paxstudio',
    'as' => 'asadispatch.admin.',
    'middleware' => ['web', 'auth', 'role:admin']
], function () {
    Route::get('/', 'AdminController@index')->name('index');
    Route::post('/settings', 'AdminController@saveSettings')->name('settings');
    Route::get('/fetch', 'AdminController@fetchWeights')->name('fetch');
});
