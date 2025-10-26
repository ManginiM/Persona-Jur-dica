@extends('layouts.app')
@section('title', 'Agregar Pregunta')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Agregar Pregunta al Chatbot</h2>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-2 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('preguntas.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold">Pregunta / Tema</label>
            <input type="text" name="pregunta" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Contenido</label>
            <textarea name="contenido" rows="5" class="w-full border rounded p-2" required></textarea>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Guardar</button>
    </form>
</div>
@endsection
