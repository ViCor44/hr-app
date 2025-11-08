<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        <div class="dh-bar">
            <h2 class="dh-bar-title">Editar Cargo</h2>
            <a href="{{ route('positions.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        <div class="dh-card">
            <form action="{{ route('positions.update', $position->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block font-medium text-gray-700">Título</label>
                    <input type="text" name="name" id="name" value="{{ $position->name }}" class="w-full border rounded-lg p-2 mt-1" required>
                </div>

                <div>
                    <label for="department_id" class="block font-medium text-gray-700">Departamento</label>
                    <select name="department_id" id="department_id" class="w-full border rounded-lg p-2 mt-1" required>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected($position->department_id == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="dh-bar-btn">Atualizar</button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.dh-style')
</x-layouts.sidebar>
