@props(['title' => config('app.name', 'Gestão RH')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <div x-data="{ open: false }" class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside :class="open ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-gradient-to-b from-white to-gray-50 border-r shadow-sm transition-transform duration-200 ease-out">
            <div class="p-5 border-b flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-blue-600 font-semibold">
                    
                    <span class="mt-6" style="font-size: 2rem;">CrewSync</span>

                </a>
            </div>

            <nav class="p-4 space-y-1">
                <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <x-slot:icon>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 12 9-9 9 9M4.5 10.5V21h15V10.5"/></svg>
                    </x-slot:icon>
                    Dashboard
                </x-sidebar-link>

                <x-sidebar-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                    <x-slot:icon>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19a4 4 0 1 0-6 0m9-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 8a3 3 0 1 0 6 0 3 3 0 0 0-6 0Z"/></svg>
                    </x-slot:icon>
                    Colaboradores
                </x-sidebar-link>

                <x-sidebar-link :href="route('departments.index')" :active="request()->routeIs('departments.*')">
                    <x-slot:icon>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h18M6 7v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7"/></svg>
                    </x-slot:icon>
                    Departamentos
                </x-sidebar-link>

                <x-sidebar-link :href="route('positions.index')" :active="request()->routeIs('positions.*')">
                    <x-slot:icon>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v12m6-6H6"/></svg>
                    </x-slot:icon>
                    Cargos
                </x-sidebar-link>

                <x-sidebar-link :href="route('leaves.index')" :active="request()->routeIs('leaves.*')">
                    <x-slot:icon>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h18M8 3v4m8-4v4M4 7v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7"/></svg>
                    </x-slot:icon>
                    Ausências
                </x-sidebar-link>

                <x-sidebar-link :href="route('attendances.index')" :active="request()->routeIs('attendances.*')">
                    <x-slot:icon>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </x-slot:icon>
                    Presenças
                </x-sidebar-link>

                @auth
                @if(auth()->user()->role === 'admin')
                    <x-sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        <x-slot:icon>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M5.121 17.804A7.975 7.975 0 0 1 12 15c1.933 0 3.68.684 5.121 1.804M15 11a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm6 1a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </x-slot:icon>
                        Utilizadores
                    </x-sidebar-link>
                @endif
            @endauth
            </nav>            
        </aside>

        {{-- Conteúdo --}}
        <div class="flex-1 min-w-0 md:ml-64 ml-0 transition-all duration-200 ease-out">
            {{-- Topbar (desktop + mobile) --}}
            <div class="sticky mr-4 top-0 z-30 bg-white border-b px-4 py-3 flex items-center justify-between">
                {{-- Botão do menu (mobile) --}}
                <button @click="open = !open" class="p-2 rounded hover:bg-gray-100" aria-label="Abrir menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5M3.75 12h16.5M3.75 18.75h16.5" />
                    </svg>
                </button>

                {{-- Saudação + logout alinhados à direita --}}
                <div class="flex items-center gap-4 ml-auto">
                    <span class="text-gray-700 text-sm md:text-base whitespace-nowrap">
                        Olá, <strong>{{ Auth::user()->name }}</strong> 👋
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button 
                            type="submit" 
                            class="bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700 transition text-sm shadow-sm">
                            Terminar Sessão
                        </button>
                    </form>
                </div>
            </div>

            <main class="p-6 md:p-8">
                @isset($header)
                    <div class="mb-6 flex items-center justify-between">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
