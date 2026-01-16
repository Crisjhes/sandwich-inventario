<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Panel Vendedor</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <a href="{{ route('vendedor.ventas.create') }}">Registrar venta</a> |
        <a href="{{ route('vendedor.mi_stock') }}">Mi stock</a> |
        <a href="{{ route('vendedor.mis_ventas') }}">Mis ventas</a>
    </div>
</x-app-layout>
