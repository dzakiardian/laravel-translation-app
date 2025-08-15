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
