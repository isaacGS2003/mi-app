<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QuizBattle') — QuizBattle</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">

    @if(file_exists(public_path('hot')))
        {{-- DEV: Vite dev server running locally --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @elseif(file_exists(public_path('build/manifest.json')))
        {{-- PRODUCTION: Load pre-built assets directly from manifest --}}
        @php
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        @endphp
        <link rel="stylesheet" href="/build/{{ $manifest['resources/css/app.css']['file'] }}">
        <script type="module" src="/build/{{ $manifest['resources/js/app.js']['file'] }}"></script>
    @else
        {{-- FALLBACK: Try @vite anyway --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('styles')
</head>
<body class="min-h-screen bg-slate-950 text-white font-sans antialiased">
    @yield('body')
    @stack('scripts')
</body>
</html>
