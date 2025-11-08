<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Gestão RH') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center relative" style="background-image: url('{{ asset('images/logo-bg.jpg') }}');">
        <div class="absolute inset-0 bg-blue-900 bg-opacity-50"></div>
        <div class="relative z-10 w-full flex justify-center px-4">
            <div class="max-w-md w-full">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>