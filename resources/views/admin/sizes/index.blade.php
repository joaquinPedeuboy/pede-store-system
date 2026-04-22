<x-app-layout>
    <div class="p-6">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Talles</h1>
                <p class="mt-2 text-gray-600 max-w-2xl">Administra tus talles, revisa su estado y accede a cada detalle desde un solo lugar.</p>
            </div>
        </div>
        <div class="bg-gray-200 p-4 rounded-xl shadow mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-center md:space-x-4 mb-4 p-2">
                <form id="searchForm" method="GET" action="{{ route('admin.sizes.index') }}" class="flex flex-col gap-3 md:flex-row md:items-center w-full max-w-4xl">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar por nombre o tipo..."
                        class="w-full md:flex-1 border border-gray-300 rounded-xl px-5 py-3 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    >
                    <div class="flex gap-2 w-full md:w-auto">
                        <button class="flex-1 md:flex-none bg-blue-500 hover:bg-blue-600 text-white p-2 md:px-5 md:py-3 rounded-xl shadow transition">
                            Buscar
                        </button>
                        <a
                            href="{{ route('admin.sizes.index') }}"
                            class="flex-1 md:flex-none bg-gray-400 hover:bg-gray-500 text-white p-2 md:px-5 md:py-3 rounded-xl text-center"
                        >
                            Limpiar filtros
                        </a>
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 max-w-xs md:flex-row md:items-center md:space-x-4">
                <a
                    href="{{ route('admin.sizes.create') }}"
                    class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition w-full md:w-auto"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Nuevo talle</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mt-4 text-green-600 bg-green-100 p-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="hidden md:block overflow-x-auto bg-white rounded-xl shadow mt-6">
            <table class="w-full text-sm text-center text-gray-700">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-3">Nombre</th>
                        <th class="p-3">Tipo</th>
                        <th class="p-3">Productos</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach($sizes as $size)
                        <tr class="border-b hover:bg-gray-50 transition {{ !$size->is_active ? 'bg-gray-100' : '' }}">
                            <td class="p-3 font-medium">{{ $size->name }}</td>
                            <td class="p-3">{{ ucfirst($size->type) }}</td>
                            <td class="p-3">
                                <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs font-semibold">
                                    {{ $size->products_count }} productos
                                </span>
                            </td>
                            <td class="p-3">
                                <span class="px-3 py-1 text-xs rounded text-white {{ $size->is_active ? 'bg-green-500' : 'bg-gray-400' }}">
                                    {{ $size->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="p-3">
                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                                        <a href="{{ route('admin.sizes.show', $size) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-xl text-xs font-semibold transition w-full sm:w-auto text-center">
                                            Ver detalle
                                        </a>
                                        <a href="{{ route('admin.sizes.edit', $size) }}"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-xl text-xs font-semibold transition w-full sm:w-auto text-center">
                                            Editar
                                        </a>
                                        <form 
                                            action="{{ route('admin.sizes.destroy', $size) }}" 
                                            method="POST" 
                                            class="w-full sm:w-auto confirm-delete"
                                            data-name="{{ $size->name }}"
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

        {{-- MOBILE --}}
        <div class="md:hidden space-y-4 mt-6">
            @foreach($sizes as $size)
                <div class="bg-white rounded-xl shadow p-4 space-y-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-lg">{{ $size->name }}</h3>
                            <p class="text-sm text-slate-500">Tipo: {{ ucfirst($size->type) }}</p>
                            <p class="mt-2 text-xs text-slate-500">
                                <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded font-semibold">
                                    {{ $size->products_count }} productos
                                </span>
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded text-white {{ $size->is_active ? 'bg-green-500' : 'bg-gray-400' }}">
                            {{ $size->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-wrap gap-2 justify-end">
                        <a href="{{ route('admin.sizes.show', $size) }}"
                            class="flex-1 min-w-[120px] bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-xl text-xs font-semibold text-center transition">
                            Ver detalle
                        </a>
                        <a href="{{ route('admin.sizes.edit', $size) }}"
                            class="flex-1 min-w-[120px] bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-xl text-xs font-semibold text-center transition">
                            Editar
                        </a>
                        <form 
                            action="{{ route('admin.sizes.destroy', $size) }}" 
                            method="POST" 
                            class="flex-1 min-w-[120px] confirm-delete"
                            data-name="{{ $size->name }}"
                        >
                            @csrf
                            @method('DELETE')
                            <button class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-xl text-xs font-semibold transition">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $sizes->links() }}
    </div>
</x-app-layout>