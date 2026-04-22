<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Talle {{ $size->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    Panel de talle
                </p>
            </div>

            <a href="{{ route('admin.sizes.index') }}"
                class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-sm font-semibold">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                    <p class="text-sm text-gray-500">Productos con este talle</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-900">{{ $totalProducts }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                    <p class="text-sm text-gray-500">Stock total</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-900">{{ $totalStock }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                    <p class="text-sm text-gray-500">Sin stock</p>
                    <h3 class="text-3xl font-bold mt-2 text-red-600">{{ $outOfStock }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                    <p class="text-sm text-gray-500">Stock bajo</p>
                    <h3 class="text-3xl font-bold mt-2 text-yellow-600">{{ $lowStock }}</h3>
                </div>

            </div>

            <!-- Alertas -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Alertas</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-red-50 border border-red-100">
                        <p class="font-semibold text-red-700">
                            {{ $outOfStock }} variantes agotadas
                        </p>
                        <p class="text-sm text-red-500">
                            Revisar reposición
                        </p>
                    </div>

                    <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-100">
                        <p class="font-semibold text-yellow-700">
                            {{ $lowStock }} variantes con stock bajo
                        </p>
                        <p class="text-sm text-yellow-600">
                            Conviene reponer pronto
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stock por productos -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Productos con este talle
                    </h3>

                    <a href="{{ route('admin.products.create') }}"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold">
                        + Producto
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b">
                            <tr class="text-left text-gray-500">
                                <th class="py-3">Producto</th>
                                <th class="py-3">Categoría</th>
                                <th class="py-3">Precio</th>
                                <th class="py-3">Costo</th>
                                <th class="py-3">Stock</th>
                                <th class="py-3">Estado</th>
                                <th class="py-3">Acción</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($stocks as $stock)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 font-medium text-gray-900">
                                        {{ $stock->product->name ?? 'N/A' }}
                                    </td>

                                    <td class="py-3 text-gray-600">
                                        {{ $stock->product->category->name ?? 'Sin categoría' }}
                                    </td>

                                    <td class="py-3">
                                        <span class="bg-green-50 text-green-700 font-semibold rounded">${{ number_format($stock->product->price ?? 0, 2) }}</span>
                                    </td>

                                    <td class="py-3">
                                        <span class="bg-blue-50 text-blue-700 font-semibold rounded">${{ number_format($stock->product->cost ?? 0, 2) }}</span>
                                    </td>

                                    <td class="py-3">
                                        {{ $stock->quantity }}
                                    </td>

                                    <td class="py-3">
                                        @if($stock->quantity == 0)
                                            <span class="text-red-600 font-semibold">Agotado</span>
                                        @elseif($stock->isLowStock() === 'low')
                                            <span class="text-yellow-600 font-semibold">Bajo</span>
                                        @else
                                            <span class="text-green-600 font-semibold">OK</span>
                                        @endif
                                    </td>

                                    <td class="py-3">
                                        @if(!$stock->product->trashed())
                                        <a class="bg-amber-100 text-amber-600 rounded p-1 font-semibold hover:bg-amber-800" href="{{ route('admin.products.edit', $stock->product) }}">
                                            Editar
                                        </a>
                                        @else
                                        <span class="text-red-600 bg-red-100 font-semibold rounded p-1">Eliminado</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-500">
                                        No hay productos con este talle
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $stocks->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>