<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-slate-50 px-6 py-5">
                <div>
                    <h1 class="text-3xl font-semibold text-slate-900">Crear producto</h1>
                    <p class="mt-1 text-sm text-slate-500">Completa los datos para agregar un nuevo producto al catálogo.</p>
                </div>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-gray-500 px-4 py-2 text-sm font-medium text-gray-200 transition hover:border-slate-400 hover:bg-gray-700"
                >
                    Volver a Productos
                </a>
            </div>

            <div class="p-6">
                <form method="POST" action="{{ route('admin.products.store') }}" novalidate>
                    @csrf

                    <div class="grid gap-4 lg:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                placeholder="Nombre"
                                value="{{ old('name') }}"
                                class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 {{ $errors->has('name') 
                                ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                            >
                            @error('name')
                                <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sku" class="block text-sm font-medium text-slate-700">SKU <span class="font-normal text-slate-500">(opcional)</span></label>
                            <input
                                type="text"
                                name="sku"
                                id="sku"
                                value="{{ old('sku') }}"
                                class="mt-2 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                                placeholder="Ej: REM-001"
                            >
                            @error('sku')
                                <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="barcode" class="block text-sm font-medium text-slate-700">Código de barras <span class="font-normal text-slate-500">(opcional)</span></label>
                            <input
                                type="text"
                                name="barcode"
                                id="barcode"
                                inputmode="numeric"
                                value="{{ old('barcode') }}"
                                class="mt-2 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                                placeholder="Ej: 7791234567890"
                            >
                            @error('barcode')
                                <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-slate-700">Categoría</label>
                            <select
                                name="category_id"
                                id="category_id"
                                class="mt-2 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                            >
                                <option value="">Sin categoría</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <div>
                            <label for="price" class="block text-sm font-medium text-slate-700">Precio</label>
                            <input
                                type="number"
                                name="price"
                                id="price"
                                placeholder="Precio"
                                min="0"
                                value="{{ old('price') }}"
                                class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 {{ $errors->has('price') 
                                ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                            >
                            @error('price')
                                <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cost" class="block text-sm font-medium text-slate-700">Costo</label>
                            <input
                                type="number"
                                name="cost"
                                id="cost"
                                placeholder="Costo"
                                value="{{ old('cost') }}"
                                min="0"
                                class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 {{ $errors->has('cost') 
                                ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                            >
                            @error('cost')
                                <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <h3 class="text-lg font-semibold text-slate-900">Stock por talle</h3>
                            <p class="text-sm text-slate-500">Ingresa la cantidad disponible para cada talle.</p>
                        </div>

                        @error('sizes')
                            <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                        @enderror

                        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($sizes as $size)
                                <div>
                                    <label for="sizes-{{ $size->id }}" class="block text-sm font-medium text-slate-700">{{ $size->name }}</label>
                                    <input
                                        type="number"
                                        name="sizes[{{ $size->id }}][quantity]"
                                        id="sizes-{{ $size->id }}"
                                        value="{{ old('sizes.' . $size->id . '.quantity', 0) }}"
                                        min="0"
                                        class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 {{ $errors->has('sizes.' . $size->id . '.quantity') 
                                        ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                        : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                                        placeholder="Cantidad en stock"
                                        
                                    >
                                    @error('sizes.' . $size->id . '.quantity')
                                        <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- COLORES --}}

                    <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4 mb-5">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">Colores disponibles</h3>
                                <p class="text-sm text-slate-500 mt-1">
                                    Selecciona los colores en los que está disponible este producto.
                                </p>
                            </div>

                            <span class="text-xs px-3 py-1 rounded-full bg-slate-100 text-slate-600 font-medium">
                                Opcional
                            </span>
                        </div>

                        @error('colors')
                            <p class="mb-4 text-sm bg-red-500 text-white rounded-xl px-4 py-2 text-center">
                                {{ $message }}
                            </p>
                        @enderror

                        <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                            @foreach($colors as $color)
                                <label
                                    class="group relative cursor-pointer"
                                >
                                    <input
                                        type="checkbox"
                                        name="colors[]"
                                        value="{{ $color->id }}"
                                        class="peer sr-only"
                                        {{ in_array($color->id, old('colors', [])) ? 'checked' : '' }}
                                    >

                                    <div
                                        class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm transition-all duration-200
                                        peer-checked:border-green-500
                                        peer-checked:ring-2 peer-checked:ring-green-100
                                        peer-checked:bg-green-50
                                        hover:border-slate-300 hover:shadow
                                        active:scale-95"
                                    >
                                        <span
                                            class="h-7 w-7 sm:h-6 sm:w-6 rounded-full border border-slate-300 shrink-0 shadow-sm"
                                            style="background-color: {{ $color->hex_code }};"
                                        ></span>

                                        <span class="text-sm truncate font-medium text-slate-700">
                                            {{ $color->name }}
                                        </span>

                                        <svg
                                            class="ml-auto h-5 w-5 text-green-600 opacity-0 transition peer-checked:opacity-100"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="description" class="block text-sm font-medium text-slate-700">Descripción del Producto</label>
                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            class="mt-2 block w-full rounded-3xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                            placeholder="Descripción del Producto"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label for="is_active" class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-4 text-sm text-slate-700 shadow-sm transition hover:border-slate-300">
                            <input
                                type="checkbox"
                                name="is_active"
                                id="is_active"
                                value="1"
                                @checked(old('is_active', 1))
                                class="h-5 w-5 rounded border-slate-300 text-green-600 focus:ring-green-500"
                            >
                            <span>Activar producto</span>
                        </label>

                        <label for="is_visible" class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-4 text-sm text-slate-700 shadow-sm transition hover:border-slate-300">
                            <input
                                type="checkbox"
                                name="is_visible"
                                id="is_visible"
                                value="1"
                                @checked(old('is_visible', 1))
                                class="h-5 w-5 rounded border-slate-300 text-green-600 focus:ring-green-500"
                            >
                            <span>Hacer visible el producto en la tienda</span>
                        </label>
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-3xl bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:ring-offset-white sm:w-auto active:scale-95"
                        >
                            Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
