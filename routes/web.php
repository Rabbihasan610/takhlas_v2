<?php

use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\User\FavoriteController;
use Illuminate\Routing\RouteRegistrar;
use Illuminate\Support\Facades\Route;

Route::get('/clear', function () {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return back();
});

// User Support Ticket
Route::controller(SupportController::class)->prefix('support')->name('support.')->group(function () {
    Route::get('/all', 'supportTicket')->name('index');
    Route::get('new', 'openSupport')->name('open');
    Route::post('create', 'storeSupport')->name('store');
    Route::get('view/{number}', 'viewSupport')->name('view');
    Route::post('reply/{number}', 'replySupport')->name('reply');
    Route::post('close/{number}', 'closeSupport')->name('close');
    Route::get('download/{number}', 'supportDownload')->name('download');
});

Route::controller(WebController::class)->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit')->name('contact.submit');

    Route::get('/about', 'about')->name('about');

    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/blog/{slug}', 'blogDetails')->name('blog.details');

    Route::get('/about', 'about')->name('about');
    Route::post('/subscribe/store', 'subscribeStore')->name('subscribe.store');


    Route::get('/service/{slug}', 'servicedetails')->name('servicedetails');

    Route::get('any-request', function () {
        return view('web.component.request_form');
    })->name('anyrequest');




    Route::get('service-request/{id}', 'serviceRequest')->name('service-request');

    Route::post('request-submit', 'requestSubmit')->name('request.submit');

    Route::get('success', 'successD')->name('success');


    Route::get('/workshop', 'workshop')->name('workshop');

    Route::get('/education-resources', 'educationResources')->name('education.resources');


    Route::get('/training', 'training')->name('training');

    Route::get('/research-development', 'researchDevelopment')->name('research.development');

    Route::get('/events', 'events')->name('events');
    Route::get('/jobs', 'jobs')->name('jobs');

    Route::get('/legal', 'legal')->name('legal');

    //web
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');
    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');
    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');
    Route::post('subscribe', 'subscribe')->name('subscribe');
    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');
    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');

});


require __DIR__ . '/auth.php';
