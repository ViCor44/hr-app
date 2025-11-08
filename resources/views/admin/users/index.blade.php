<x-layouts.sidebar>
    <main class="dh-content">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Utilizadores</h1>
            </div>

            <!-- Mensagens de sucesso -->
            @if (session('success'))
                <div class="mb-4 p-4 text-green-700 bg-green-100 border border-green-300 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabela de Utilizadores -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="min-w-full border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nome</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Função</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Estado</th>
                            <th class="px-6 py-3 text-right text-sm font-semibold text-gray-600">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 capitalize">
                                    {{ ucfirst($user->role) }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($user->status === 'approved')
                                        <span class="px-3 py-1 text-green-700 bg-green-100 rounded-full text-xs font-semibold">Aprovado</span>
                                    @else
                                        <span class="px-3 py-1 text-yellow-700 bg-yellow-100 rounded-full text-xs font-semibold">Pendente</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-sm space-x-3">
                                    @if ($user->status != 'approved')
                                        <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 font-medium">
                                                Aprovar
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                        Editar
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium"
                                            onclick="return confirm('Tem a certeza que quer eliminar este utilizador?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginação -->
            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </div>
    </main>
    @include('partials.dh-style')
</x-layouts.sidebar>
