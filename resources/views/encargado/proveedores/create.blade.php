@extends('layouts.app')
@section('title','Nuevo proveedor')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Nuevo proveedor</h1>

    <form method="POST" action="{{ route('encargado.proveedores.store') }}" class="space-y-4">
        @csrf
        @include('encargado.proveedores._form')

        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('encargado.proveedores.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Guardar</button>
        </div>
    </form>
@endsection
