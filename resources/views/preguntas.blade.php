@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">

    <h1 class="text-xl font-bold mb-4">Gestionar Preguntas</h1>

    <!-- Crear -->
    <form method="POST" action="{{ route('preguntas.store') }}" class="space-y-3 bg-white p-4 rounded shadow">
        @csrf
        <div>
            <label class="font-semibold">Pregunta</label>
            <input name="pregunta" class="w-full border p-2 rounded" placeholder="Pregunta">
        </div>

        <div>
            <label class="font-semibold">Respuesta</label>
            <textarea name="contenido" class="w-full border p-2 rounded" placeholder="Respuesta"></textarea>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
    </form>

    <!-- Listado -->
    <h2 class="text-lg font-bold mt-6">Preguntas cargadas</h2>

    <table class="w-full border mt-3 text-sm bg-white shadow rounded overflow-hidden">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border w-1/2">Pregunta</th>
                <th class="p-2 border text-center">Ver</th>
                <th class="p-2 border text-center">Editar</th>
                <th class="p-2 border text-center">Eliminar</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($preguntas as $p)
            <tr>
                <td class="border p-2">{{ $p->pregunta }}</td>

                <!-- Ver -->
                <td class="border p-2 text-center">
                    <button 
                        onclick="openViewModal(`{{ $p->pregunta }}`, `{!! addslashes($p->contenido) !!}`)"
                        class="bg-blue-500 text-white px-3 py-1 rounded">
                        Ver
                    </button>
                </td>

                <!-- Editar -->
                <td class="border p-2 text-center">
                    <button 
                        onclick="openEditModal({{ $p->id }}, `{{ $p->pregunta }}`, `{!! addslashes($p->contenido) !!}`)"
                        class="bg-yellow-500 text-white px-3 py-1 rounded">
                        Editar
                    </button>
                </td>

                <!-- Eliminar -->
                <td class="border p-2 text-center">
                    <form method="POST" action="{{ route('preguntas.destroy', $p->id) }}">
                        @csrf @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                    </form>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>

</div>

<!-- Modal Ver -->
<div id="viewModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded shadow-lg max-w-xl w-full">
        <h2 class="text-xl font-bold mb-4" id="viewPregunta"></h2>
        <div id="viewContenido" class="prose max-w-full"></div>
        <button onclick="closeViewModal()" class="mt-4 bg-gray-600 text-white px-4 py-2 rounded">Cerrar</button>
    </div>
</div>

<!-- Modal Editar -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center">
    <div class="bg-white p-6 rounded shadow-lg max-w-xl w-full">
        <h2 class="text-xl font-bold mb-4">Editar Pregunta</h2>

        <form method="POST" id="editForm">
            @csrf @method('PUT')

            <label class="font-semibold">Pregunta</label>
            <input id="editPregunta" name="pregunta" class="w-full border p-2 rounded mb-3">

            <label class="font-semibold">Respuesta</label>
            <textarea id="editContenido" name="contenido" class="w-full border p-2 rounded mb-3"></textarea>

            <div class="flex justify-end gap-2 mt-3">
                <button type="button" onclick="closeEditModal()" class="bg-gray-600 text-white px-4 py-2 rounded">Cancelar</button>
                <button class="bg-green-600 text-white px-4 py-2 rounded">Guardar</button>
            </div>
        </form>

    </div>
</div>

<script>
function openViewModal(pregunta, contenido) {
    document.getElementById('viewPregunta').innerText = pregunta;
    document.getElementById('viewContenido').innerHTML = contenido;
    document.getElementById('viewModal').classList.remove('hidden');
    document.getElementById('viewModal').classList.add('flex');
}

function closeViewModal() {
    document.getElementById('viewModal').classList.add('hidden');
    document.getElementById('viewModal').classList.remove('flex');
}

function openEditModal(id, pregunta, contenido) {
    document.getElementById('editPregunta').value = pregunta;
    document.getElementById('editContenido').value = contenido;
    document.getElementById('editForm').action = "/preguntas/" + id;
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
}
</script>

@endsection
