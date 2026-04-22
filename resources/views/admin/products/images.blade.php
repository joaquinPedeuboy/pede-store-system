@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@endpush

<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-slate-50 px-6 py-5">
                <div>
                    <h1 class="text-3xl font-semibold text-slate-900">Subir imágenes del producto</h1>
                    <p class="mt-1 text-sm text-slate-500">Arrastra y suelta para subir nuevas imágenes.</p>
                    <p class="text-sm text-slate-500">Máximo 6 imágenes.</p>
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
                            <p class="text-sm text-slate-500">Máximo 6 Imagenes</p>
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
                    <div id="image-errors" 
                        class="mt-4 hidden rounded-3xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                    <button
                        type="button"
                        onclick="window.location.href='{{ route('admin.products.index', $product) }}'"
                        class="inline-flex w-full items-center justify-center rounded-3xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white sm:w-auto"
                    >
                        Guardar Imágenes
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>