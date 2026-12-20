<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'Backend\DashboardController@index')->name('dashboard');

Route::namespace('Backend')->prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('contacts', 'ContactController')->except('show')->middleware('permission:manage contacts');
    Route::resource('leads', 'LeadController')->except('show')->middleware('permission:manage leads');
    Route::resource('clients', 'ClientController')->except('show')->middleware('permission:manage clients');
    Route::resource('meta-connections', 'MetaConnectionController')->except('show')->middleware('permission:manage meta connections');
    Route::get('whatsapp', 'WhatsAppController@index')->name('whatsapp.index')->middleware('permission:manage whatsapp');
    Route::get('whatsapp/contacts/{contact}', 'WhatsAppController@show')->name('whatsapp.show')->middleware('permission:manage whatsapp');
    Route::post('whatsapp/contacts/{contact}/messages', 'WhatsAppController@send')->name('whatsapp.send')->middleware('permission:manage whatsapp');
    Route::get('failed-jobs', 'FailedJobsController@index')->name('failed-jobs.index')->middleware('permission:view failed jobs');
    Route::post('failed-jobs/{id}/retry', 'FailedJobsController@retry')->name('failed-jobs.retry')->middleware('permission:view failed jobs');
});
