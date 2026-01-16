@extends('layouts.app')

@section('title', 'Mis ventas')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Mis ventas</h1>

    <div class="bg-white border rounded">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Fecha</th>
                <th class="text-left p-3">Menú</th>
                <th class="text-left p-3">Cantidad</th>
                <th class="text-left p-3">Acción</th>
            </tr>
            </thead>
            <tbody>
            @forelse($ventas as $v)
                <tr class="border-t">
                    <td class="p-3">{{ $v->fecha_venta }}</td>
                    <td class="p-3">{{ $v->menu }}</td>
                    <td class="p-3">{{ $v->cantidad_ventas }}</td>
                    <td class="p-3">
                        <a class="underline text-blue-600"
                           href="{{ route('vendedor.mis_ventas.show', $v->id) }}">
                            Ver consumos
                        </a>
                    </td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-3" colspan="4">Aún no registraste ventas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $ventas->links() }}
    </div>
@endsection
