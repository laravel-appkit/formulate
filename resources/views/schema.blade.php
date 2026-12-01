<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    </head>
    <body class="font-sans antialiased bg-gray-100 h-100vh" x-data="{darkMode: $persist(false)}" :class="darkMode ? 'dark scheme-dark' : ''">
        <x-appkit::app>
            <div class="bg-gray-100 dark:bg-gray-900">
                <div class="p-8">
                    <x-appkit::card>

                        <x-formulate::schema-renderer :$schema />

                    </x-appkit::card>
                </div>
            </div>
        </x-appkit:app>
    </body>
</html>
