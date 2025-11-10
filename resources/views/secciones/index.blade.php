@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">
  <h1 class="text-xl font-bold">Gestionar Secciones</h1>

  <!-- Crear -->
  <form method="POST" action="{{ route('secciones.store') }}" class="bg-white p-4 rounded shadow space-y-3">
    @csrf
    <div>
      <label class="font-semibold">Slug</label>
      <input name="slug" class="w-full border p-2 rounded" placeholder="que-es">
    </div>
    <div>
      <label class="font-semibold">Título</label>
      <input name="titulo" class="w-full border p-2 rounded">
    </div>
    <div>
      <label class="font-semibold">Contenido (HTML)</label>
      <textarea name="contenido" class="w-full border p-2 rounded" rows="6"></textarea>
    </div>
    <div class="flex justify-end">
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
    </div>
  </form>

  <h2 class="text-lg font-bold">Secciones</h2>

  <table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
      <tr>
        <th class="p-2 border">Slug</th>
        <th class="p-2 border">Título</th>
        <th class="p-2 border text-center">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($secciones as $s)
      <tr>
        <td class="p-2 border">{{ $s->slug }}</td>
        <td class="p-2 border">{{ $s->titulo }}</td>
        <td class="p-2 border text-center">

          <!-- VER -->
          <button onclick="openView(`{{ addslashes($s->titulo) }}`, `{{ addslashes($s->contenido) }}`)"
                  class="bg-blue-500 text-white px-3 py-1 rounded">
            Ver
          </button>

          <!-- EDITAR -->
          <button onclick="openEdit({{ $s->id }}, '{{ addslashes($s->slug) }}', '{{ addslashes($s->titulo) }}', `{{ addslashes($s->contenido) }}`)"
                  class="bg-yellow-500 text-white px-3 py-1 rounded">
            Editar
          </button>

          <!-- ELIMINAR -->
          <form method="POST" action="{{ route('secciones.destroy', $s->id) }}" style="display:inline-block;">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-3 py-1 rounded"
                    onclick="return confirm('¿Seguro que querés eliminar esta sección?')">
              Eliminar
            </button>
          </form>

        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<!-- Modal VER -->
<div id="viewModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center">
  <div class="bg-white p-6 rounded shadow-lg max-w-2xl w-full overflow-y-auto max-h-[90vh]">
    <h3 id="v_titulo" class="text-lg font-bold mb-3"></h3>
    <div id="v_contenido" class="prose max-w-none"></div>
    <div class="flex justify-end mt-4">
      <button onclick="closeView()" class="bg-gray-700 text-white px-3 py-1 rounded">Cerrar</button>
    </div>
  </div>
</div>

<!-- Modal EDITAR -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center">
  <div class="bg-white p-6 rounded shadow-lg max-w-2xl w-full">
    <h3 class="text-lg font-bold mb-3">Editar Sección</h3>
    <form id="editForm" method="POST">
      @csrf @method('PUT')

      <div>
        <label>Slug</label>
        <input id="e_slug" name="slug" class="w-full border p-2 rounded mb-2">
      </div>

      <div>
        <label>Título</label>
        <input id="e_titulo" name="titulo" class="w-full border p-2 rounded mb-2">
      </div>

      <div>
        <label>Contenido (HTML)</label>
        <textarea id="e_contenido" name="contenido" class="w-full border p-2 rounded mb-2" rows="8"></textarea>
      </div>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeEdit()" class="bg-gray-600 text-white px-3 py-1 rounded">Cancelar</button>
        <button class="bg-green-600 text-white px-3 py-1 rounded">Guardar</button>
      </div>
    </form>
  </div>
</div>


<script>
// VER
function openView(titulo, contenido){
  document.getElementById('v_titulo').textContent = titulo;
  document.getElementById('v_contenido').innerHTML = contenido;
  document.getElementById('viewModal').classList.remove('hidden');
  document.getElementById('viewModal').classList.add('flex');
}

function closeView(){
  document.getElementById('viewModal').classList.add('hidden');
  document.getElementById('viewModal').classList.remove('flex');
}

// EDITAR
function openEdit(id, slug, titulo, contenido){
  document.getElementById('e_slug').value = slug;
  document.getElementById('e_titulo').value = titulo;
  document.getElementById('e_contenido').value = contenido;

  document.getElementById('editForm').action = '/secciones/' + id;

  document.getElementById('editModal').classList.remove('hidden');
  document.getElementById('editModal').classList.add('flex');
}

function closeEdit(){
  document.getElementById('editModal').classList.add('hidden');
  document.getElementById('editModal').classList.remove('flex');
}
</script>
@endsection
