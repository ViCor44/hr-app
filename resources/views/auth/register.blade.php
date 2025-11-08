<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-8 px-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-lg p-8">
            <div class="mb-6 text-center">
                <x-application-logo class="h-12 w-12 mx-auto text-blue-600" />
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Criar nova conta</h2>
                <p class="text-gray-500 text-sm mt-1">Preencha os dados para se registar no sistema.</p>
            </div>

            <!-- Mensagem de sucesso ou erro -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg p-3">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Nome -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome completo</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Palavra-passe</label>
                    <input id="password" type="password" name="password" required
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                </div>

                <!-- Confirmar Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar palavra-passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                </div>

                <!-- Botão -->
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        Registar
                    </button>
                </div>

                <!-- Link para login -->
                <div class="text-center text-sm mt-4">
                    <span class="text-gray-600">Já tem conta?</span>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Entrar</a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
