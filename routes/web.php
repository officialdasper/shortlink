<?php

    use App\Http\Controllers\RedirectShortLinkController;
    use Illuminate\Support\Facades\Route;

    //Route::get('/', function () {
    //    return view('welcome');
    //});

    Route::get('/{code}', RedirectShortLinkController::class)
        ->where('code', '[0-9a-z]{8}')
        ->name('short-links.redirect');
