@extends('layouts.app')
@section('title','Nueva categoría')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Nueva categoría</h1>

    <form method="POST" action="{{ route('admin.categorias.store') }}" class="space-y-4">
        @csrf
        @include('admin.categorias._form')

        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('admin.categorias.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Guardar</button>
        </div>
    </form>
@endsection
