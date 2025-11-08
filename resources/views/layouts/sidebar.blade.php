<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Gestão RH') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-white border-r shadow-sm flex flex-col">
            <div class="p-6 border-b">
                <a href="{{ route('dashboard') }}" class="text-xl font-semibold text-blue-600">
                    <x-application-logo class="h-8 w-auto inline-block mr-1" />
                    
                </a>
            </div>

            <nav class="flex-1 p-4 space-y-2 text-gray-700">
                <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    🏠 Dashboard
                </x-sidebar-link>

                <x-sidebar-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                    👥 Colaboradores
                </x-sidebar-link>

                <x-sidebar-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                    🏢 Departamentos
                </x-sidebar-link>

                <x-sidebar-link :href="route('positions.index')" :active="request()->routeIs('positions.*')">
                    💼 Cargos
                </x-sidebar-link>

                <x-sidebar-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                    🌴 Ausências
                </x-sidebar-link>

                <x-sidebar-link :href="route('attendances.index')" :active="request()->routeIs('attendances.*')">
                    ⏰ Presenças
                </x-sidebar-link>
            </nav>

            <div class="p-4 border-t text-sm text-gray-600">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left hover:text-red-600 transition">
                        🚪 Terminar sessão
                    </button>
                </form>
            </div>
        </aside>

        {{-- Conteúdo principal --}}
        <main class="flex-1 p-8 overflow-y-auto">
            @isset($header)
                <div class="mb-6 border-b pb-2">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </main>

    </div>
</body>
</html>
