<x-app-layout>
    <div class="p-6">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Categorías</h1>
                <p class="mt-2 text-gray-600 max-w-2xl">Administra tus categorías, revisa su estado y accede a cada detalle desde un solo lugar.</p>
            </div>
        </div>

        <div class="bg-gray-200 p-4 rounded-xl shadow mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-center md:space-x-4 mb-4 p-2">
                <form id="searchForm" method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-col gap-3 md:flex-row md:items-center w-full max-w-4xl">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar por nombre..."
                        class="w-full md:flex-1 border border-gray-300 rounded-xl px-5 py-3 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    >
                    <div class="flex gap-2 w-full md:w-auto">
                        <button class="flex-1 md:flex-none bg-blue-500 hover:bg-blue-600 text-white p-2 md:px-5 md:py-3 rounded-xl shadow transition">
                            Buscar
                        </button>
                        <a
                            href="{{ route('admin.categories.index') }}"
                            class="flex-1 md:flex-none bg-gray-400 hover:bg-gray-500 text-white p-2 md:px-5 md:py-3 rounded-xl text-center"
                        >
                            Limpiar filtros
                        </a>
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 max-w-xs md:flex-row md:items-center md:space-x-4">
                <a
                    href="{{ route('admin.categories.create') }}"
                    class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition w-full md:w-auto"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Nueva categoría</span>
                </a>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="p-4">Nombre</th>
                            <th class="p-4">Descripción</th>
                            <th class="p-4">Productos</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($categories as $category)
                            <tr class="hover:bg-gray-50 transition {{ !$category->is_active ? 'bg-gray-50' : '' }}">
                                <td class="p-4 font-medium text-gray-900">{{ $category->name }}</td>
                                <td class="p-4 text-gray-600">{{ $category->description ?? '-' }}</td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $category->products_count }} productos
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold text-white {{ $category->is_active ? 'bg-green-600' : 'bg-gray-500' }}">
                                        {{ $category->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                                        <a href="{{ route('admin.categories.show', $category) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-xl text-xs font-semibold transition w-full sm:w-auto text-center">
                                            Ver detalle
                                        </a>
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-xl text-xs font-semibold transition w-full sm:w-auto text-center">
                                            Editar
                                        </a>
                                        <form 
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            method="POST" 
                                            class="w-full sm:w-auto confirm-delete"
                                            data-name="{{ $category->name }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-xl text-xs font-semibold transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- mobile --}}
            <div class="md:hidden divide-y divide-gray-200">
                @foreach($categories as $category)
                    <div class="p-4 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h2 class="text-lg font-semibold text-gray-900 truncate">{{ $category->name }}</h2>
                                <p class="mt-1 text-sm text-gray-600 truncate">{{ $category->description ?? 'Sin descripción' }}</p>
                            </div>
                            <span class="inline-flex rounded-full bg-{{ $category->is_active ? 'green-600' : 'gray-500' }} px-3 py-1 text-xs font-semibold text-white">
                                {{ $category->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ $category->products_count }} productos
                            </span>
                            <div class="flex flex-1 flex-wrap gap-2 justify-end">
                                <a href="{{ route('admin.categories.show', $category) }}"
                                    class="flex-1 min-w-[120px] bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-xl text-xs font-semibold text-center transition">
                                    Ver detalle
                                </a>
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="flex-1 min-w-[120px] bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-xl text-xs font-semibold text-center transition">
                                    Editar
                                </a>
                                <form 
                                    action="{{ route('admin.categories.destroy', $category) }}" 
                                    method="POST" 
                                    class="flex-1 min-w-[120px] confirm-delete"
                                    data-name="{{ $category->name }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-xl text-xs font-semibold transition">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6">
            {{ $categories->links('pagination::tailwind') }}
        </div>
    </div>
</x-app-layout>