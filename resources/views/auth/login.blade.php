<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CrewSync — Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Pequena animação de fade + slide */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>
</head>

<body class="antialiased">

    <!-- Fundo com imagem abstrata -->
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center relative"
         style="background-image: url('{{ asset('images/login-bg.jpg') }}');">

        <!-- Overlay para contraste -->
        <div class="absolute inset-0 bg-blue-900/30 backdrop-blur-sm"></div>

        <!-- CARD DE LOGIN -->
        <div class="relative z-10 w-11/12 sm:w-2/3 md:w-1/3 lg:w-1/4 bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/40 p-8 animate-fade-in-up">

            <!-- Logo e título -->
            <div class="text-center mb-6">
                <h1 class="text-3xl font-extrabold text-blue-700">CrewSync</h1>
                <p class="text-gray-500 mt-1">Acede à tua conta</p>
            </div>

            <!-- Mensagens de status -->
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600 font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <!-- FORMULÁRIO -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div class="p-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full mt-1 p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="p-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full mt-1 p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lembrar sessão + Recuperar -->
                <div class="p-4 flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember"
                               class="text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <span class="ml-2 text-gray-700 text-sm">Lembrar sessão</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">
                        Esqueceste-te da senha?
                    </a>
                </div>

                <!-- Botão -->
                <div class="p-4">
                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold shadow-md transition">
                        Entrar
                    </button>
                </div>
            </form>

            <!-- Rodapé -->
            <p class="text-center text-sm text-gray-400 mt-6">
                &copy; {{ date('Y') }} CrewSync — Todos os direitos reservados
            </p>
        </div>
    </div>

</body>
</html>
