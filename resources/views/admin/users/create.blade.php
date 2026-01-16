@extends('layouts.app')
@section('title','Nuevo usuario')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Nuevo usuario</h1>

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf
        @include('admin.users._form')
        <div class="flex gap-3">
            <a class="px-4 py-2 border rounded" href="{{ route('admin.users.index') }}">Volver</a>
            <button class="px-4 py-2 bg-green-600 text-white rounded">Guardar</button>
        </div>
    </form>
@endsection
