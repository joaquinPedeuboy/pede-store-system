<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h2>
                <p class="mt-2 text-sm text-gray-500 max-w-2xl">Vista general de la categoría, su inventario y los productos asociados.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('admin.categories.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                    Volver
                </a>
                <a href="{{ route('admin.categories.edit', $category) }}"
                    class="inline-flex items-center justify-center rounded-2xl bg-yellow-500 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-600 transition">
                    Editar categoría
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-4 m-2 md:m-0">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Total productos</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $totalProducts }}</p>
                </div>
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Stock total</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $totalStock }}</p>
                </div>
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Sin stock</p>
                    <p class="mt-3 text-3xl font-bold text-red-600">{{ $outOfStock }}</p>
                </div>
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Valor inventario</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">${{ number_format($inventoryValue,2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 m-2 md:m-0">
                <div class="rounded-3xl border border-yellow-100 bg-yellow-50 p-6 shadow-sm">
                    <p class="text-sm font-semibold text-yellow-700">Alertas</p>
                    <p class="mt-3 text-lg font-bold text-yellow-900">{{ $lowStock }} productos con stock bajo</p>
                </div>
                <div class="rounded-3xl border border-red-100 bg-red-50 p-6 shadow-sm">
                    <p class="text-sm font-semibold text-red-700">Productos agotados</p>
                    <p class="mt-3 text-lg font-bold text-red-900">{{ $outOfStock }} productos</p>
                </div>
            </div>

            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Productos de la categoría</h3>
                        <p class="mt-1 text-sm text-gray-500">Busca, edita o crea productos directamente desde aquí.</p>
                    </div>
                    <a href="{{ route('admin.products.create') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        + Producto
                    </a>
                </div>

                <div class="mt-6 overflow-hidden rounded-3xl border border-gray-100">
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-700">
                            <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-600">
                                <tr>
                                    <th class="px-6 py-4">Producto</th>
                                    <th class="px-6 py-4">Precio</th>
                                    <th class="px-6 py-4">Costo</th>
                                    <th class="px-6 py-4">Stock</th>
                                    <th class="px-6 py-4">Estado</th>
                                    <th class="px-6 py-4">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($products as $product)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                                        <td class="px-6 py-4 "><span class="text-green-700 bg-green-100 rounded-lg p-1">${{ number_format($product->price,2) }}</span></td>
                                        <td class="px-6 py-4"><span class="text-amber-700 bg-amber-100 rounded-lg p-1">${{ number_format($product->cost,2) }}</span></td>
                                        <td class="px-6 py-4 text-gray-700">{{ $product->totalStock() }}</td>
                                        <td class="px-6 py-4">
                                            @if($product->totalStock() == 0)
                                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Agotado</span>
                                            @elseif($product->totalStock() <= 5)
                                                <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">Bajo</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">OK</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-medium">Editar</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">Sin productos en esta categoría</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-4 p-4">
                        @forelse($products as $product)
                            <div class="rounded-3xl border border-gray-200 bg-gray-50 p-4 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="text-base font-semibold text-gray-900 truncate">{{ $product->name }}</h4>
                                        <p class="mt-1 text-xs text-gray-500 truncate"><span class="text-green-700 bg-green-100 rounded-lg p-1">${{ number_format($product->price,2) }}</span> · <span class="text-amber-700 bg-amber-100 rounded-lg p-1">${{ number_format($product->cost,2) }}</span></p>
                                    </div>
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">Stock {{ $product->totalStock() }}</span>
                                </div>
                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        @if($product->totalStock() == 0) Agotado @elseif($product->totalStock() <= 5) Bajo @else OK @endif
                                    </span>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">Editar</a>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6 text-center text-gray-500">Sin productos en esta categoría</div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6">
                    {{ $products->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>