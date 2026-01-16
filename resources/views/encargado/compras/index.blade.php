@extends('layouts.app')
@section('title','Compras')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Compras</h1>
        <a href="{{ route('encargado.compras.create') }}"
           class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
            Nueva compra
        </a>
    </div>

    @if(session('ok'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-700 text-sm">
            {{ session('ok') }}
        </div>
    @endif

    <form class="mb-4">
        <input name="q" value="{{ $q }}"
               class="border rounded p-2 w-full"
               placeholder="Buscar por proveedor u observación...">
    </form>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">Fecha</th>
                <th class="p-3 text-left">Proveedor</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($compras as $c)
                <tr class="border-t">
                    <td class="p-3">{{ $c->fecha_compra }}</td>
                    <td class="p-3">{{ $c->proveedor?->nombre ?? '-' }}</td>
                    <td class="p-3">{{ $c->total !== null ? number_format($c->total, 3) : '-' }}</td>
                    <td class="p-3">
                        <a class="underline text-blue-600" href="{{ route('encargado.compras.show', $c->id) }}">
                            Ver
                        </a>
                    </td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="4">No hay compras registradas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $compras->links() }}</div>
@endsection
