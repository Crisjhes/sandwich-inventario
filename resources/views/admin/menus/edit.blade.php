@extends('layouts.app')
@section('title','Editar menú')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Editar menú</h1>

    <form method="POST" action="{{ route('admin.menus.update', $menu->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        @include('admin.menus._form')

        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('admin.menus.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Actualizar</button>
        </div>
    </form>
@endsection
