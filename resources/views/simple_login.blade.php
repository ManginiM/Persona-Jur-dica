@extends('layouts.app')

@section('title','Ingreso simple')

@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Ingreso</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('simple.login.post') }}?next={{ request('next') }}">

        @csrf
        <label class="block mb-2">Nombre</label>
        <input name="name" class="w-full border p-2 rounded mb-4" value="{{ old('name') }}" required>

        <label class="block mb-2">Contraseña</label>
        <input type="password" name="password" class="w-full border p-2 rounded mb-4" required>

        <button class="w-full bg-blue-600 text-white py-2 rounded">Entrar</button>
    </form>
</div>
@endsection
