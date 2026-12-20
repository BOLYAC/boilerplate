<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'Backend\DashboardController@index')->name('dashboard');

Route::namespace('Backend')->prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('contacts', 'ContactController')->except('show')->middleware('permission:manage contacts');
    Route::resource('leads', 'LeadController')->except('show')->middleware('permission:manage leads');
    Route::resource('clients', 'ClientController')->except('show')->middleware('permission:manage clients');
    Route::resource('meta-connections', 'MetaConnectionController')->except('show')->middleware('permission:manage meta connections');
});
