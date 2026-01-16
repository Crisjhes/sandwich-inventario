<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Mi stock</h2>
    </x-slot>

    <div class="p-6">
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Unidad</th>
                    <th>Cantidad</th>
                    <th>Actualizado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stock as $row)
                    <tr>
                        <td>{{ $row->producto }}</td>
                        <td>{{ $row->unidad_medida }}</td>
                        <td>{{ $row->cantidad }}</td>
                        <td>{{ $row->updated_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No tienes stock asignado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
