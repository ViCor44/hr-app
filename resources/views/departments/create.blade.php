<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Novo Departamento</h2>
            <a href="{{ route('departments.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <form action="{{ route('departments.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block font-medium text-gray-700">Nome</label>
                    <input type="text" name="name" id="name" class="w-full border rounded-lg p-2 mt-1" required>
                </div>

                <div>
                    <label for="description" class="block font-medium text-gray-700">Descrição</label>
                    <textarea name="description" id="description" rows="4" class="w-full border rounded-lg p-2 mt-1"></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="dh-bar-btn">Guardar</button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
