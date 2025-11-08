<div id="employeeModal" class="fixed inset-0 hidden z-50 bg-gray-900 bg-opacity-50 flex items-center justify-center">
    <div class="bg-white w-[95%] max-w-2xl rounded-2xl shadow-lg overflow-hidden relative animate-fadeIn">

        <!-- Botão fechar -->
        <button onclick="closeEmployeeModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 text-2xl">&times;</button>

        <!-- Cabeçalho com foto e nome -->
        <div class="flex flex-col items-center py-8 border-b">
            <img id="modal-photo" class="w-48 h-48 rounded-full object-cover border mb-4" alt="Foto do Colaborador">

            <h2 id="modal-name" class="text-2xl font-semibold text-gray-800"></h2>
            <p id="modal-position" class="text-gray-600"></p>
            <p id="modal-department" class="text-gray-500 text-sm"></p>
            <p id="modal-status" class="mt-2 font-semibold text-green-600"></p>
        </div>

        <!-- Corpo com detalhes -->
        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Informações Pessoais</h3>
                <p><strong>Email:</strong> <span id="modal-email" class="text-gray-700"></span></p>
                <p><strong>Telefone:</strong> <span id="modal-phone" class="text-gray-700"></span></p>
                <p><strong>Data de Nascimento:</strong> <span id="modal-birth" class="text-gray-700"></span></p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Informações Profissionais</h3>
                <p><strong>Data de Contratação:</strong> <span id="modal-hire" class="text-gray-700"></span></p>
            </div>
        </div>

        <!-- Rodapé -->
        <div class="px-6 py-4 bg-gray-50 border-t text-right">
            <a id="modal-view-profile" href="#" 
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Ver Perfil Completo
            </a>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.97); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
  animation: fadeIn 0.2s ease-in-out;
}
</style>

<script>
function openEmployeeModal(employee) {
    const modal = document.getElementById('employeeModal');
    modal.classList.remove('hidden');

    document.getElementById('modal-photo').src = employee.photo_url;
    document.getElementById('modal-name').innerText = `${employee.first_name} ${employee.last_name}`;
    document.getElementById('modal-position').innerText = employee.position?.name || '—';
    document.getElementById('modal-department').innerText = employee.department?.name || '—';
    document.getElementById('modal-status').innerText = employee.status === 'active' ? 'Ativo' : 'Inativo';
    document.getElementById('modal-email').innerText = employee.email || '—';
    document.getElementById('modal-phone').innerText = employee.phone || '—';
    document.getElementById('modal-birth').innerText = employee.birth_date_formatted || '—';
    document.getElementById('modal-hire').innerText = employee.hire_date_formatted || '—';
    document.getElementById('modal-view-profile').href = `/employees/${employee.id}`;
}

function closeEmployeeModal() {
    document.getElementById('employeeModal').classList.add('hidden');
}
</script>
