<x-layouts.sidebar>
    <main class="dh-content">
        <div class="p-6">
            <h1 class="text-2xl font-semibold mb-6">Editar Utilizador</h1>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Função</label>
                    <select name="role" id="role" class="border-gray-300 rounded-lg w-full">
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                        <option value="rh" {{ $user->role === 'rh' ? 'selected' : '' }}>Recursos Humanos</option>
                        <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="supervisor" {{ $user->role === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Utilizador</option>
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Guardar</button>
                </div>
            </form>
        </div>
    </main>
    @include('partials.dh-style')
</x-layouts.sidebar>
