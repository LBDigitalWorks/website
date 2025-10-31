<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Elvarg') }} — RSPS</title>
        <meta name="description" content="{{ config('app.description', 'Elvarg — a unique RuneScape Private Server') }}">
        <meta name="theme-color" content="#9b5cff">

        <!-- Google Font (Cinzel) -->
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&display=swap" rel="stylesheet">

        <!-- Elvarg Styles -->
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
        <link rel="icon" href="{{ asset('images/logo.webp') }}" type="image/webp" />

        <!-- Scripts -->
        @vite(['resources/js/app.js'])
    </head>
    <body>
        @include('layouts.header')

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        @include('layouts.footer')

        <!-- Core site JS -->
        <script src="{{ asset('js/main.js') }}" defer></script>

        @stack('scripts')
    </body>
</html>
