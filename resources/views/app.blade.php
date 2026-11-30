<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title inertia>{{ config('app.name', 'Template Creator') }}</title>

        <!-- Fonts & TinyMCE -->
        <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}">
        <script src="{{ asset('assets/tinymce/js/tinymce/tinymce.min.js') }}"></script>

        <!-- Scripts -->
        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.jsx'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900 min-h-screen">
        @inertia
    </body>
</html>
