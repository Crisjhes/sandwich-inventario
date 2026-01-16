@extends('layouts.app')

@section('title', 'Mi stock')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Mi stock asignado</h1>

    <div class="bg-white border rounded overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-3">Producto</th>
                    <th class="text-left p-3">Unidad</th>
                    <th class="text-left p-3">Cantidad</th>
                    <th class="text-left p-3">Actualizado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $it)
                    <tr class="border-t">
                        <td class="p-3">{{ $it->producto }}</td>
                        <td class="p-3">{{ $it->unidad_medida }}</td>
                        <td class="p-3">{{ $it->cantidad }}</td>
                        <td class="p-3">{{ $it->updated_at }}</td>
                    </tr>
                @empty
                    <tr class="border-t">
                        <td class="p-3" colspan="4">
                            No tienes stock asignado aún (o fue devuelto). Pide al encargado que realice una asignación.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
