<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden">
            <div class="bg-slate-50 px-6 py-5 border-b border-slate-200">
                <h1 class="text-3xl font-semibold text-slate-900">Editar categoría</h1>
                <p class="mt-1 text-sm text-slate-500">Actualiza el nombre o la descripción de la categoría.</p>
            </div>

            <div class="p-6">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $category->name) }}"
                            placeholder="Nombre de la categoría"
                            class="mt-2 block w-full rounded-3xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 {{ $errors->has('name') 
                                ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-700 bg-red-100 rounded-xl px-3 py-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-700">Descripción</label>
                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            placeholder="Descripción opcional"
                            class="mt-2 block w-full rounded-3xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 {{ $errors->has('description') 
                                ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                        >{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-700 bg-red-100 rounded-xl px-3 py-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.categories.index') }}"
                            class="inline-flex items-center justify-center rounded-3xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100"
                        >
                            Cancelar
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-3xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                        >
                            Actualizar categoría
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>