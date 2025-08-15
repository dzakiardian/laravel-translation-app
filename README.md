
# Laravel Translation App

A application build use laravel for learn how to use mcamara/laravel-localization for translate my application.


## Installation mcamara/laravel-localization

In my case, im direct to installation mcamara/laravel-localization. lest started

First you can install 
- mcamara/laravel-localization

```bash
  composer require mcamara/laravel-localization
```

## Config files

You must publish config files to manage language for to use in your app.

```bash
  php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
```

You can edit manage language in config/laravellocalization.php

## Middleware

In laravel 11/12 up you can put middleware in bootstrap/app.php

```bash
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // put here
        $middleware->alias([
            'localeSessionRedirect' => LocaleSessionRedirect::class,
            'localizationRedirect' => LaravelLocalizationRedirectFilter::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
```

## Route

And in the route routes/web.php you can write your code like this

```bash
<?php

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [
            'localeSessionRedirect',
            'localizationRedirect',
        ]
    ],
    function () {
        Route::get('/', function () {
            return view('home');
        })->name('home');
    }
);
```

## View 

And the end, in the view you can write your code

```bash
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <title>Multi Language</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
    <main class="h-screen w-screen flex items-center justify-center bg-[url(/public/images/lorezia.jpg)] bg-center bg-no-repeat bg-cover">
        <div class="text-center text-slate-200">
            <h2 class="text-3xl font-bold mb-1">{{ __('messages.welcome') }}</h2>
            <h1 class="text-6xl font-extrabold mb-2">PT. Lorezia Indo Utama</h1>
            <p class="mb-8 text-slate-900 font-medium">{{ __('messages.description') }}</p>
            <p class="mb-6 font-medium">{{ __('messages.change_language') }}:</p>
            <a class="text-black border-2 border-black rounded px-5 py-2" href="{{ LaravelLocalization::getLocalizedURL('id', null, [], true) }}">Indonesia</a>
            <a class="text-black border-2 border-black rounded px-5 py-2" href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}">English</a>
        </div>
    </main>
</body>

</html>
```

