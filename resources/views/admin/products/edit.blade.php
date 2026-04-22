@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@endpush

<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-slate-50 px-6 py-5">
                <div>
                    <h1 class="text-3xl font-semibold text-slate-900">Editar producto</h1>
                    <p class="mt-1 text-sm text-slate-500">Administra los datos y las imágenes del producto.</p>
                </div>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-gray-500 px-4 py-2 text-sm font-medium text-gray-200 transition hover:border-slate-400 hover:bg-gray-700"
                >
                    Volver a Productos
                </a>
            </div>

            <div class="p-6 space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Imágenes del Producto</h2>
                            <p class="text-sm text-slate-500">Arrastra y suelta para subir nuevas imágenes.</p>
                            <p class="text-sm text-slate-500">Maximo 6 Imagenes</p>
                            <p class="text-sm text-slate-500">Formato recomendado: JPG, PNG. Máx. 5MB por imagen.</p>
                        </div>
                        <span class="text-sm text-slate-500">Producto: {{ $product->name }}</span>
                    </div>

                    <form
                        action="{{ route('admin.products.images.store', $product) }}"
                        class="dropzone mt-5 border-dashed border-2 border-slate-300 rounded-3xl bg-white p-6 text-center shadow-sm transition hover:border-slate-400"
                        id="product-images-dropzone"
                        data-product-id="{{ $product->id }}"
                        data-existing-images="{{ $product->images->toJson() }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                    </form>
                    <div id="image-errors" class="mt-4 hidden rounded-3xl bg-red-50 border border-red-200 p-4 text-sm text-red-700"></div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <form method="POST" action="{{ route('admin.products.update', $product) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="grid gap-4 lg:grid-cols-2">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name', $product->name) }}"
                                    class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 {{ $errors->has('name') 
                                    ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                    : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}"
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
                                    value="{{ old('sku', $product->sku) }}"
                                    class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 {{ $errors->has('sku') 
                                    ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                    : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}"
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
                                    value="{{ old('barcode', $product->barcode) }}"
                                    class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 {{ $errors->has('barcode') 
                                    ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                    : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}"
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
                                    class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 {{ $errors->has('category_id') 
                                    ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                    : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}"
                                >
                                    <option value="">Sin categoría</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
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
                                    min="0"
                                    value="{{ old('price', $product->price) }}"
                                    class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 {{ $errors->has('price') 
                                    ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                    : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}"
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
                                    min="0"
                                    value="{{ old('cost', $product->cost) }}"
                                    class="mt-2 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 {{ $errors->has('cost') 
                                    ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                    : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}"
                                >
                                @error('cost')
                                    <p class="mt-2 text-sm bg-red-500 text-white my-2 rounded-lg p-2 text-center">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <h3 class="text-lg font-semibold text-slate-900">Stock por talle</h3>
                                <p class="text-sm text-slate-500">Actualiza las cantidades para cada talle.</p>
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
                                            value="{{ old('sizes.' . $size->id . '.quantity', $stock[$size->id]->quantity ?? 0) }}"
                                            min="0"
                                            class="mt-2 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                        >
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
                                        Administra los colores asociados al producto.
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

                            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                            @foreach($colors as $color)
                                <label class="group relative cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="colors[]"
                                        value="{{ $color->id }}"
                                        class="peer sr-only"
                                        {{
                                            in_array(
                                                $color->id,
                                                old(
                                                    'colors',
                                                    $product->colors->pluck('id')->toArray()
                                                )
                                            ) ? 'checked' : ''
                                        }}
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
                                class="mt-2 block w-full rounded-3xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <label for="is_active" class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-4 text-sm text-slate-700 shadow-sm transition hover:border-slate-300">
                                <input type="hidden" name="is_active" value="0">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    id="is_active"
                                    value="1"
                                    {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                    class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                >
                                <span>Activar producto</span>
                            </label>

                            <label for="is_visible" class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-4 text-sm text-slate-700 shadow-sm transition hover:border-slate-300">
                                <input type="hidden" name="is_visible" value="0">
                                <input
                                    type="checkbox"
                                    name="is_visible"
                                    id="is_visible"
                                    value="1"
                                    {{ old('is_visible', $product->is_visible) ? 'checked' : '' }}
                                    class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                >
                                <span>Hacer visible el producto en la tienda</span>
                            </label>
                        </div>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center rounded-3xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white sm:w-auto"
                            >
                                Actualizar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
