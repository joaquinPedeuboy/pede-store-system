<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden">
            <div class="bg-slate-50 px-6 py-5 border-b border-slate-200">
                <h1 class="text-3xl font-semibold text-slate-900">Editar talle</h1>
                <p class="mt-1 text-sm text-slate-500">Actualiza el nombre o el tipo del talle seleccionado.</p>
            </div>

            <div class="p-6">
                <form action="{{ route('admin.sizes.update', $size) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $size->name) }}"
                            placeholder="Nombre (ej: M, 40x60)"
                            class="mt-2 block w-full rounded-3xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2 {{ $errors->has('name') 
                                ? 'border-red-500 focus:ring-red-100 focus:border-red-500' 
                                : 'border-slate-300 focus:border-green-500 focus:ring-green-100' }}"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-700 bg-red-100 rounded-xl px-3 py-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-700">Tipo</label>
                        <select
                            name="type"
                            id="type"
                            class="mt-2 block w-full rounded-3xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-100"
                        >
                            <option value="general" {{ old('type', $size->type) == 'general' ? 'selected' : '' }}>General</option>
                            <option value="cuadros" {{ old('type', $size->type) == 'cuadros' ? 'selected' : '' }}>Cuadros</option>
                        </select>
                        @error('type')
                            <p class="mt-2 text-sm text-red-700 bg-red-100 rounded-xl px-3 py-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.sizes.index') }}"
                            class="inline-flex items-center justify-center rounded-3xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100"
                        >
                            Cancelar
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-3xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                        >
                            Actualizar talle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>