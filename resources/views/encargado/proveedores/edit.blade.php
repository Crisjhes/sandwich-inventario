@extends('layouts.app')
@section('title','Editar proveedor')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Editar proveedor</h1>

    <form method="POST" action="{{ route('encargado.proveedores.update', $proveedor->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('encargado.proveedores._form')

        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('encargado.proveedores.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Actualizar</button>
        </div>
    </form>
@endsection
