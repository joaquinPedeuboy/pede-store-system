<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row space-y-3 text-center md:text-left items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Panel de Administración') }}
                </h2>
                <p class="text-sm text-gray-500">
                    Resumen general del negocio en tiempo real
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Estadísticas Principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Total Productos -->
                <div class="bg-white border border-gray-100 overflow-hidden shadow rounded-2xl p-6 m-2 sm:m-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Productos</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalProducts }}</p>
                            <p class="text-sm text-gray-500 mt-2">
                                Productos en inventario
                            </p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 6H6.28l-.31-1.243A1 1 0 005 3H3z"/>
                                <path d="M16 16a2 2 0 11-4 0 2 2 0 014 0z"/>
                                <path d="M4 16a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Stock Bajo -->
                <div class="bg-white border border-gray-100 overflow-hidden shadow rounded-2xl p-6 m-2 sm:m-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Stock Bajo</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $lowStockProducts->count() }}</p>
                            <p class="text-sm text-gray-500 mt-2">
                                Productos con stock bajo
                            </p>
                        </div>
                        <div class="bg-yellow-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Sin Stock -->
                <div class="bg-white border border-gray-100 overflow-hidden shadow rounded-2xl p-6 m-2 sm:m-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Stock Crítico</p>
                            <h3 class="text-3xl font-bold text-red-600 mt-2">
                                {{ $outOfStockCount }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-2">
                                Productos agotados
                            </p>
                        </div>
                        <div class="bg-red-100 rounded-full p-3">
                            <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Productos Visibles -->
                <div class="bg-white border border-gray-100 overflow-hidden shadow rounded-2xl p-6 m-2 sm:m-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Productos Visibles</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">{{ $visibleProducts }}</p>
                            <p class="text-sm text-gray-500 mt-2">
                                Disponibles para clientes
                            </p>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 0 1-1.125-1.125v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-2.25Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <p class="text-sm text-gray-500">Productos Activos</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $activeProducts }}
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Productos disponibles para venta
                    </p>
                </div> --}}
            </div>

            <!-- Ingresos y Estadísticas Mensuales -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <!-- Ingresos Totales -->
                {{-- <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ingresos Totales</h3>
                    <div class="flex items-baseline gap-2">
                        <p class="text-4xl font-bold text-gray-900">${{ number_format($totalRevenue, 2) }}</p>
                        <p class="text-sm text-gray-600">Este mes: ${{ number_format($monthlyRevenue, 2) }}</p>
                    </div>
                </div> --}}

                <!-- Información General -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Información General</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Categorías:</span>
                            <span class="font-semibold">{{ $totalCategories }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Usuarios:</span>
                            <span class="font-semibold">{{ $totalUsers }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Productos Activos:</span>
                            <span class="font-semibold">{{ $activeProducts }}</span>
                        </div>
                    </div>
                </div>
                <!-- Acciones rápidas -->
                <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-5">
                        Acciones rápidas
                    </h3>

                    <div class="grid grid-cols-2 gap-4">

                        <a href="{{ route('admin.products.create') }}"
                            class="p-4 rounded-xl bg-sky-600 hover:bg-sky-700 text-white transition text-center font-medium">
                            + Producto
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                            class="p-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white transition text-center font-medium">
                            Categorías
                        </a>

                        <a href="{{ route('admin.products.index') }}"
                            class="p-4 rounded-xl bg-lime-600 hover:bg-lime-700 text-white transition text-center font-medium">
                            Inventario
                        </a>

                        <a href="{{ route('admin.sizes.index') }}"
                            class="p-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition text-center font-medium">
                            Tamaños
                        </a>

                    </div>
                </div>
            </div>

            <!-- Filas con contenido detallado -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Productos con Stock Bajo -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex gap-2 items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-yellow-500 bg-yellow-100 rounded-full">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900">Stock Bajo o Agotado</h3>
                        </div>

                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold hover:bg-blue-100 hover:text-blue-800 transition duration-200 shadow-sm border border-blue-100">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19l-7-7 7-7" />
                                </svg>

                                Ver todos
                        </a>
                    </div>
                    
                    @if($lowStockProducts->count() > 0)
                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            @foreach($lowStockProducts as $product)
                                <div class="flex justify-between items-start p-4 bg-gray-50 rounded-2xl border-l-4 border-yellow-400 shadow-sm hover:shadow-md transition">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 text-sm">
                                            {{ $product->name }}
                                        </h4>

                                        <p class="text-xs text-gray-500 mt-1">
                                            Stock total:
                                            <span class="font-semibold text-gray-800">
                                                {{ $product->totalStock() }} unidades
                                            </span>
                                            @foreach($product->stock as $stock)
                                                <p class="text-xs text-gray-500">
                                                    {{ $stock->size->name ?? 'N/A' }}: 
                                                    <span class="font-semibold {{ $stock->isLowStock() === 'out' ? 'text-red-600' : 'text-yellow-600' }}">
                                                        {{ $stock->quantity }} 
                                                    </span>
                                                </p>
                                            @endforeach
                                        </p>
                                    </div>

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100 transition">

                                        Editar
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-10 text-center">
                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-green-100 mb-4">
                                <svg class="w-7 h-7 text-green-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <p class="text-sm font-semibold text-gray-800">
                                Todos los productos tienen buen stock
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                No hay alertas pendientes
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Productos sin Actualizar -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-blue-500 bg-blue-100 rounded-xl">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 2.994v2.25m10.5-2.25v2.25m-14.252 13.5V7.491a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v11.251m-18 0a2.25 2.25 0 0 0 2.25 2.25h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5m-6.75-6h2.25m-9 2.25h4.5m.002-2.25h.005v.006H12v-.006Zm-.001 4.5h.006v.006h-.006v-.005Zm-2.25.001h.005v.006H9.75v-.006Zm-2.25 0h.005v.005h-.006v-.005Zm6.75-2.247h.005v.005h-.005v-.005Zm0 2.247h.006v.006h-.006v-.006Zm2.25-2.248h.006V15H16.5v-.005Z" />
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900">Sin Actualizar (+30 días)</h3>
                        </div>
                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold hover:bg-blue-100 hover:text-blue-800 transition duration-200 shadow-sm border border-blue-100">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19l-7-7 7-7" />
                                </svg>

                                Ver todos
                        </a>
                    </div>
                    
                    @if($productsNotUpdated->count() > 0)
                        <div class="space-y-4 max-h-96 overflow-y-auto pr-1">

                            @foreach($productsNotUpdated as $product)
                                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition p-4">

                                    <!-- Header -->
                                    <div class="flex justify-between items-start gap-3">

                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900 text-sm">
                                                {{ $product->name }}
                                            </h4>

                                            <p class="text-xs text-gray-500 mt-1">
                                                Última actualización:
                                                <span class="font-semibold text-blue-700">
                                                    {{ $product->updated_at->diffForHumans() }}
                                                </span>
                                            </p>
                                        </div>

                                        <a href="{{ route('admin.products.edit', $product) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100 transition">
                                            Editar
                                        </a>

                                    </div>

                                    <!-- Datos -->
                                    <div class="mt-4 flex flex-wrap gap-2">

                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">
                                            Precio: ${{ number_format($product->price, 2) }}
                                        </span>

                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-50 text-gray-700 border border-gray-100">
                                            Costo: ${{ number_format($product->cost, 2) }}
                                        </span>

                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">
                                            Revisar
                                        </span>

                                    </div>

                                </div>
                            @endforeach

                        </div>
                    @else
                        <div class="py-10 text-center">

                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-green-100 mb-4">
                                <svg class="w-7 h-7 text-green-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <p class="text-sm font-semibold text-gray-800">
                                Todos los productos están actualizados
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                No hay productos pendientes de revisión
                            </p>

                        </div>
                    @endif
                </div>
            </div>

            <!-- Productos Recientes y Top Stock -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Productos Recientemente Agregados -->
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

                    <!-- Header -->
                    <div class="flex justify-between items-center mb-5">
                        <div>
                            <div class="flex gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-amber-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Productos Recientes
                                </h3>
                            </div>
                            <p class="text-sm text-gray-500">
                                Últimos productos agregados al catálogo
                            </p>
                        </div>

                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold hover:bg-blue-100 hover:text-blue-800 transition duration-200 shadow-sm border border-blue-100">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19l-7-7 7-7" />
                                </svg>

                                Ver todos
                        </a>
                    </div>

                    <!-- Lista -->
                    <div class="space-y-3">

                        @forelse($recentProducts as $product)

                            <div class="flex justify-between items-center gap-3 p-4 rounded-2xl border border-gray-100 hover:shadow-md hover:border-blue-100 transition bg-gray-50">

                                <div class="flex-1 min-w-0">

                                    <p class="text-sm font-semibold text-gray-900 truncate">
                                        {{ $product->name }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap gap-2">

                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                            Nuevo
                                        </span>

                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                            {{ $product->created_at->format('d/m/Y H:i') }}
                                        </span>

                                    </div>

                                </div>

                                <a href="{{ route('admin.products.edit', $product) }}"
                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 transition shrink-0">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 5l7 7-7 7" />
                                    </svg>

                                </a>

                            </div>

                        @empty

                            <div class="py-10 text-center">

                                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-gray-100 mb-4">
                                    <svg class="w-7 h-7 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 12H4" />
                                    </svg>
                                </div>

                                <p class="text-sm font-semibold text-gray-700">
                                    Sin productos recientes
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Cuando agregues nuevos productos aparecerán aquí
                                </p>

                            </div>

                        @endforelse

                    </div>
                </div>

                <!-- Productos con Mayor Stock -->
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

                    <!-- Header -->
                    <div class="flex justify-between items-center mb-5">
                        <div>
                            <div class="flex gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-amber-950 bg-amber-50">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Mayor Stock
                                </h3>
                            </div>
                            <p class="text-sm text-gray-500">
                                Productos con más unidades disponibles
                            </p>
                        </div>

                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold hover:bg-blue-100 hover:text-blue-800 transition duration-200 shadow-sm border border-blue-100">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19l-7-7 7-7" />
                                </svg>

                                Ver todos
                        </a>
                    </div>

                    <!-- Lista -->
                    <div class="space-y-3">

                        @forelse($topStockProducts as $product)

                            <div class="flex justify-between items-center gap-3 p-4 rounded-2xl border border-gray-100 hover:shadow-md hover:border-indigo-100 transition bg-gray-50">

                                <!-- Info -->
                                <div class="flex-1 min-w-0">

                                    <p class="text-sm font-semibold text-gray-900 truncate">
                                        {{ $product['name'] }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap gap-2">

                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            Stock: {{ $product['totalStock'] }}
                                        </span>

                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">
                                            ${{ number_format($product['price'], 2) }}
                                        </span>

                                    </div>

                                </div>

                                <!-- Badge ranking -->
                                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ $loop->iteration }}
                                </div>

                            </div>

                        @empty

                            <div class="py-10 text-center">

                                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-gray-100 mb-4">
                                    <svg class="w-7 h-7 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 12H4" />
                                    </svg>
                                </div>

                                <p class="text-sm font-semibold text-gray-700">
                                    Sin productos
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Cuando cargues productos aparecerán aquí
                                </p>

                            </div>

                        @endforelse

                    </div>
                </div>
            </div>

            <!-- Categorías Activas -->
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 mb-8">

                <!-- Header -->
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            🏷️ Categorías Más Activas
                        </h3>
                        <p class="text-sm text-gray-500">
                            Categorías con mayor cantidad de productos
                        </p>
                    </div>

                    <a href="{{ route('admin.categories.index') }}"
                    class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                        Ver todas
                    </a>
                </div>

                @if($activeCategories->count() > 0)

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                        @foreach($activeCategories as $category)

                            <div class="group relative p-5 rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 via-white to-indigo-50 hover:shadow-md hover:-translate-y-1 transition">

                                <!-- Ranking -->
                                <div class="absolute top-3 right-3 w-8 h-8 rounded-xl bg-white shadow-sm text-blue-700 flex items-center justify-center text-xs font-bold">
                                    {{ $loop->iteration }}
                                </div>

                                <!-- Nombre -->
                                <h4 class="font-semibold text-gray-900 text-sm pr-10 leading-snug">
                                    {{ $category['name'] }}
                                </h4>

                                <!-- Cantidad -->
                                <div class="mt-5">
                                    <p class="text-3xl font-bold text-blue-700">
                                        {{ $category['productCount'] }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        productos cargados
                                    </p>
                                </div>

                                <!-- Botón -->
                                <div class="mt-5">
                                    <a href="{{ route('admin.categories.show', $category['id']) }}"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900 transition">

                                        Ver detalle

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M9 5l7 7-7 7" />
                                        </svg>

                                    </a>
                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="py-10 text-center">

                        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-gray-100 mb-4">
                            <svg class="w-7 h-7 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20 12H4" />
                            </svg>
                        </div>

                        <p class="text-sm font-semibold text-gray-700">
                            Sin categorías
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            Cuando agregues categorías aparecerán aquí
                        </p>

                    </div>

                @endif

            </div>

            {{-- Talles --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

                <!-- Header -->
                <div class="flex justify-between items-start mb-6">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            📏 Talles Cargados
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Talles disponibles en el sistema
                        </p>
                    </div>

                    <a href="{{ route('admin.sizes.index') }}"
                    class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                        Ver todos
                    </a>

                </div>

                <!-- Número principal -->
                <div class="flex items-end gap-3">

                    <h3 class="text-4xl font-bold text-gray-900 leading-none">
                        {{ $totalSizes }}
                    </h3>

                    <span class="text-sm text-gray-500 pb-1">
                        registrados
                    </span>

                </div>

                <!-- Footer -->
                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">

                    <p class="text-md text-gray-600">
                        <span class="text-lg font-semibold text-green-700">
                            {{ $usedSizes }}
                        </span>
                        en uso
                    </p>

                    <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                        Activos
                    </span>

                </div>

            </div>
            <!-- Gráfica de Ventas últimos 7 días -->
            {{-- <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Ventas Últimos 7 Días</h3>
                <div class="flex items-end gap-2 h-48 justify-around">
                    @foreach($last7Days as $day)
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-gradient-to-t from-blue-500 to-blue-400 rounded-t" 
                                    style="height: {{ max($day['sales'] / 10, 20) }}px; min-height: 20px;"
                                    title="${{ number_format($day['sales'], 2) }}">
                            </div>
                            <span class="text-xs text-gray-600">{{ $day['date'] }}</span>
                            <span class="text-xs font-semibold text-gray-900">${{ number_format($day['sales'], 0) }}</span>
                        </div>
                    @endforeach
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>