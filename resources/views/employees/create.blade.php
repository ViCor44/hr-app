<x-layouts.sidebar>
    <x-slot name="header"></x-slot>

    <main class="dh-content">
        {{-- Header --}}
        <div class="dh-bar">
            <h2 class="dh-bar-title">Novo Colaborador</h2>
            <a href="{{ route('employees.index') }}" class="dh-bar-btn">Voltar</a>
        </div>

        {{-- Card principal --}}
        <div class="dh-card">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Coluna esquerda: Foto --}}
                    <div class="flex flex-col items-center">
                        <img id="photo-preview" src="{{ asset('images/default-avatar.png') }}"
                             alt="Pré-visualização da foto"
                             class="w-40 h-40 rounded-full object-cover border mb-4">

                        <label for="photo"
                               class="cursor-pointer bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                            Selecionar Foto
                        </label>
                        <input type="file" name="photo" id="photo" class="hidden"
                               accept="image/*"
                               onchange="previewPhoto(event)">
                    </div>

                    {{-- Coluna direita: Dados do colaborador --}}
                    <div class="space-y-4">

                        <div>
                            <label for="department_id" class="block font-medium text-gray-700">Departamento</label>
                            <select name="department_id" id="department_id" class="w-full border rounded-lg p-2 mt-1" required>
                                <option value="">Selecione...</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="position_id" class="block font-medium text-gray-700">Cargo</label>
                            <select name="position_id" id="position_id" class="w-full border rounded-lg p-2 mt-1" required>
                                <option value="">Selecione...</option>
                                @foreach ($positions as $pos)
                                    <option value="{{ $pos->id }}" data-department="{{ $pos->department_id }}">
                                        {{ $pos->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block font-medium text-gray-700">Primeiro Nome</label>
                                <input type="text" name="first_name" id="first_name" class="w-full border rounded-lg p-2 mt-1" required>
                            </div>
                            <div>
                                <label for="last_name" class="block font-medium text-gray-700">Apelido</label>
                                <input type="text" name="last_name" id="last_name" class="w-full border rounded-lg p-2 mt-1" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block font-medium text-gray-700">Email</label>
                                <input type="email" name="email" id="email" class="w-full border rounded-lg p-2 mt-1" required>
                            </div>
                            <div>
                                <label for="phone" class="block font-medium text-gray-700">Telefone</label>
                                <input type="text" name="phone" id="phone" class="w-full border rounded-lg p-2 mt-1">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="hire_date" class="block font-medium text-gray-700">Data de Contratação</label>
                                <input type="date" name="hire_date" id="hire_date" class="w-full border rounded-lg p-2 mt-1">
                            </div>
                            <div>
                                <label for="birth_date" class="block font-medium text-gray-700">Data de Nascimento</label>
                                <input type="date" name="birth_date" id="birth_date" class="w-full border rounded-lg p-2 mt-1">
                            </div>
                        </div>

                        {{-- Toggle Ativo/Inativo --}}
                        <div class="flex items-center justify-between border-t pt-4">
                            <span class="font-medium text-gray-700">Estado</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="status" value="active" class="sr-only peer" checked>
                                <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-green-500
                                            after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                            after:bg-white after:border-gray-300 after:border after:rounded-full
                                            after:h-5 after:w-5 after:transition-all
                                            peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
                                <span class="ml-3 text-sm text-gray-600">Ativo</span>
                            </label>
                        </div>

                        <div class="flex justify-end pt-6">
                            <button type="submit" class="dh-bar-btn">Guardar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    @include('partials.dh-style')

    {{-- JS para pré-visualização da foto e filtragem dinâmica de cargos --}}
    <script>
        function previewPhoto(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('photo-preview').src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        const departmentSelect = document.getElementById('department_id');
        const positionSelect = document.getElementById('position_id');
        const allPositions = Array.from(positionSelect.options);

        departmentSelect.addEventListener('change', () => {
            const depId = departmentSelect.value;
            positionSelect.innerHTML = '<option value="">Selecione...</option>';
            allPositions.forEach(opt => {
                if (!depId || opt.dataset.department === depId) {
                    positionSelect.appendChild(opt);
                }
            });
        });
    </script>
</x-layouts.sidebar>
