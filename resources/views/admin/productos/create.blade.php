@extends('layouts.app')
@section('title','Nuevo producto')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Nuevo producto</h1>

    <form method="POST" action="{{ route('admin.productos.store') }}" class="space-y-4">
        @csrf
        @include('admin.productos._form')

        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('admin.productos.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Guardar</button>
        </div>
    </form>
@endsection
