<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Listado de Productos</h1>

        <div class="bg-gray-200 p-4 rounded-xl shadow mb-6">
    
            <div class="flex flex-col md:flex-row md:items-center md:justify-center md:space-x-4 mb-4 p-2">
                
                <form id="searchForm" method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col gap-3 md:flex-row md:items-center w-full max-w-4xl">
                    <input 
                        type="text" 
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar por nombre o código de barras..."
                        class="w-full md:flex-1 border border-gray-300 rounded-xl px-5 py-3 text-base 
                            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    >
                    <select name="category" class="w-full md:w-64 border border-gray-300 rounded-xl px-4 py-3 text-base
                        focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Todas las categorías</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" 
                                {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="flex gap-2 w-full md:w-auto">
                        <button class="flex-1 md:flex-none bg-blue-500 hover:bg-blue-600 text-white p-2 md:px-5 md:py-3 rounded-xl shadow transition">
                            Buscar
                        </button>
                        <a 
                            href="{{ route('admin.products.index') }}" 
                            class="flex-1 md:flex-none bg-gray-400 hover:bg-gray-500 text-white p-2 md:px-5 md:py-3 rounded-xl text-center"
                        >
                            Limpiar filtros
                        </a>
                    </div>
                </form>
            </div>

            <div class="flex flex-col gap-2 max-w-xs md:flex-row md:items-center md:space-x-4">
                <button 
                    type="button"
                    onclick="openScannerModal()"
                    class="bg-purple-500 text-white px-4 py-2 rounded-lg md:hidden"
                >
                    Escanear código
                </button>

                <!-- MODAL -->
                <div id="scannerModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex flex-col">
                    <div class="flex justify-between items-center p-4 text-white">
                        <span class="font-semibold">Escanear código</span>
                        <button type="button" onclick="closeScannerModal()" class="text-xl">✕</button>
                    </div>

                    <div class="relative flex-1">
                        <!-- VIDEO -->
                        <div id="scanner" class="absolute inset-0 overflow-hidden"></div>

                        <!-- Overlay con hueco -->
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
    
                            <!-- Oscurecer todo -->
                            <div class="absolute inset-0 bg-black opacity-50"></div>

                            <!-- Ventana transparente -->
                            <div class="relative w-72 h-40 border-2 border-green-400 rounded-lg overflow-hidden z-20">
                                <div class="scan-line"></div>
                            </div>

                        </div>
                    </div>

                    <div class="p-4 text-center text-white text-sm opacity-80">
                        Apuntá la cámara al código de barras
                    </div>
                </div>

                <!-- Botón crear -->
                <a 
                    href="{{ route('admin.products.create') }}" 
                    class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition w-full md:w-auto"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Crear producto</span>
                </a>
            </div>
        </div>

        <div class="hidden md:block overflow-x-auto bg-white rounded-xl shadow mt-6">

            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-3">Producto</th>
                        <th class="p-3">Precio</th>
                        <th class="p-3">Categoría</th>
                        <th class="p-3">Stock</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Visibilidad</th>
                        <th class="p-3 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @foreach($products as $product)
                        <tr class="border-b hover:bg-gray-50 transition {{ !$product->is_active ? 'bg-gray-100' : '' }}">
                            
                            <!-- Producto -->
                            <td class="p-3 flex items-center gap-3">
                                @if($product->mainImage)
                                    <img src="{{ asset('storage/' . $product->mainImage->path) }}" class="w-10 h-10 rounded object-cover">
                                @endif
                                <span class="font-medium">{{ $product->name }}</span>
                            </td>

                            <td class="p-3"><span class="bg-green-100 text-green-500 p-1 rounded">${{ $product->price }}</span></td>

                            <td class="p-3">{{ $product->category->name ?? '-' }}</td>

                            <!-- Stock -->
                            <td class="p-3">
                                <div class="text-xs">
                                    <span class="px-2 py-1 rounded font-black
                                        {{ $product->totalStock() == 0 ? 'bg-red-100 text-red-600' : 'bg-gray-200' }}">
                                        Total: {{ $product->totalStock() }}
                                    </span>
                                    <div class="mt-1">
                                        @foreach ($product->stock as $s)
                                            <div class="flex items-center gap-2 m-1 {{ $s->isLowStock() == 'out' ? 'text-red-600 font-bold' : ($s->isLowStock() == 'low' ? 'text-yellow-500 font-semibold' : '') }}">
                                                {{ $s->size?->name ?? 'Único' }}: {{ $s->quantity }}
                                                @if ($s->isLowStock() == 'out')
                                                    <span class="bg-red-500 text-white px-2 text-xs">
                                                        Sin stock
                                                    </span>
                                                @elseif ($s->isLowStock() == 'low')
                                                    <span class="bg-yellow-500 text-white px-2 text-xs">
                                                        Bajo stock
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                </div>
                            </td>

                            <!-- Estado -->
                            <td class="p-3">
                                <button 
                                    onclick="toggleProduct({{ $product->id }}, this)"
                                    class="px-3 py-1 text-xs rounded text-white 
                                    {{ $product->is_active ? 'bg-green-500' : 'bg-gray-400' }}"
                                >
                                    {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                                </button>
                            </td>

                            <!-- Visibilidad -->
                            <td class="p-3">
                                <button 
                                    onclick="toggleVisibility({{ $product->id }}, this)"
                                    class="px-3 py-1 text-xs rounded text-white 
                                    {{ $product->is_visible ? 'bg-blue-500' : 'bg-gray-400' }}"
                                >
                                    {{ $product->is_visible ? 'Visible' : 'Oculto' }}
                                </button>
                            </td>

                            <!-- Acciones -->
                            <td class="p-3 flex gap-2 justify-center">
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                                    Editar
                                </a>

                                <form 
                                    action="{{ route('admin.products.destroy', $product) }}" 
                                    method="POST"
                                    class="confirm-delete"
                                    data-name="{{ $product->name }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                        Eliminar
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

        {{-- MOBILE --}}
        <div class="md:hidden space-y-4 mt-6">
            @foreach($products as $product)
                <div class="bg-white rounded-xl shadow p-4 space-y-2">

                    <!-- Header -->
                    <div class="flex justify-between items-center">
                        <h2 class="font-semibold">{{ $product->name }}</h2>
                        @if($product->mainImage)
                            <img src="{{ asset('storage/' . $product->mainImage->path) }}" class="w-10 h-10 rounded object-cover">
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-sm bg-green-100 rounded p-1 text-green-500">${{ $product->price }}</span>
                    </div>
                    <p class="text-sm text-gray-500">
                        Categoria: {{ $product->category->name ?? 'Sin categoría' }}
                    </p>

                    <!-- Stock -->
                    <div class="text-sm">
                        <span class="font-medium">
                            Stock total: {{ $product->totalStock() }}
                        </span>

                        @foreach ($product->stock as $s)
                            <div class="{{ $s->isLowStock() == 'out' ? 'text-red-600 font-bold' : ($s->isLowStock() == 'low' ? 'text-yellow-500 font-semibold' : '') }}">
                                {{ $s->size?->name ?? 'Único' }}: {{ $s->quantity }}
                            
                                @if ($s->isLowStock() == 'out')
                                    <span class="bg-red-500 text-white px-2 text-xs">
                                        Sin stock
                                    </span>
                                @elseif ($s->isLowStock() == 'low')
                                    <span class="bg-yellow-500 text-white px-2 text-xs">
                                        Bajo stock
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Botones -->
                    <div class="flex flex-wrap gap-2 pt-2">

                        <button 
                            onclick="toggleProduct({{ $product->id }}, this)"
                            class="flex-1 text-white px-3 py-1 rounded text-sm 
                            {{ $product->is_active ? 'bg-green-500' : 'bg-gray-400' }}"
                        >
                            {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                        </button>

                        <button 
                            onclick="toggleVisibility({{ $product->id }}, this)"
                            class="flex-1 text-white px-3 py-1 rounded text-sm 
                            {{ $product->is_visible ? 'bg-blue-500' : 'bg-gray-400' }}"
                        >
                            {{ $product->is_visible ? 'Visible' : 'Oculto' }}
                        </button>

                        <a href="{{ route('admin.products.edit', $product) }}" 
                            class="flex-1 text-center bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                            Editar
                        </a>

                        <form 
                            action="{{ route('admin.products.destroy', $product) }}" 
                            method="POST"
                            class="confirm-delete flex-1"
                            data-name="{{ $product->name }}"
                        >
                            @csrf
                            @method('DELETE')
                            <button class="w-full bg-red-500 text-white px-3 py-1 rounded text-sm">
                                Eliminar
                            </button>
                        </form>

                    </div>

                </div>
            @endforeach
        </div>

        <div class="my-10">
            {{ $products->links('pagination::tailwind') }}
        </div>
    </div>

@push('scripts')
<script src="https://unpkg.com/@ericblade/quagga2/dist/quagga.min.js"></script>
<script>
    
function toggleProduct(id, button) {
    button.disabled = true
    button.innerText = '...'
    fetch(`/admin/products/${id}/toggle`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        // actualizar botón sin recargar
        if (data.is_active) {
            button.classList.remove('bg-gray-400')
            button.classList.add('bg-green-500')
            button.disabled = false
            button.innerText = 'Activo'
        } else {
            button.classList.remove('bg-green-500')
            button.classList.add('bg-gray-400')
            button.disabled = false
            button.innerText = 'Inactivo'
        }
    })
    .catch(() => {  
        button.disabled = false
        button.innerText = 'Error'
    })
}

function toggleVisibility(id, button) {
    fetch(`/admin/products/${id}/toggle-visibility`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.is_visible) {
            button.classList.remove('bg-gray-400')
            button.classList.add('bg-blue-500')
            button.innerText = 'Visible'
        } else {
            button.classList.remove('bg-blue-500')
            button.classList.add('bg-gray-400')
            button.innerText = 'Oculto'
        }
    })
}

let scannerRunning = false;
let detectedOnce = false;

function openScannerModal() {
    const modal = document.getElementById('scannerModal');
    const scanner = document.getElementById('scanner');

    modal.classList.remove('hidden');
    scanner.innerHTML = ''; // limpia video/canvas anterior

    setTimeout(() => {
        startScanner();
    }, 150);
}

function closeScannerModal() {
    const modal = document.getElementById('scannerModal');
    modal.classList.add('hidden');
    stopScanner();
}

function startScanner() {
    const scanner = document.getElementById('scanner');
    const form = document.getElementById('searchForm');
    const input = form.querySelector('input[name="search"]');

    if (scannerRunning) return;

    detectedOnce = false;

    Quagga.init({
        inputStream: {
            type: "LiveStream",
            target: scanner,
            constraints: {
                facingMode: {
                    ideal: "environment"
                },
                width: { ideal: 1280 },
                height: { ideal: 720 },
                aspectRatio: { ideal: 1.7777777778 }
            },
            area: {
                top: "40%",
                right: "15%",
                left: "15%",
                bottom: "40%"
            }
        },
        locate: false,
        locator: {
            patchSize: "large",
            halfSample: false,
        },
        numOfWorkers: navigator.hardwareConcurrency || 4,
        frequency: 7,
        decoder: {
            readers: ["ean_reader", "ean_8_reader"]
        },
    }, function (err) {
        if (err) {
            console.error(err);
            alert('No se pudo acceder a la cámara');
            closeScannerModal();
            return;
        }

        scannerRunning = true;
        Quagga.start();
        const video = scanner.querySelector('video');

        if (video) {
            video.setAttribute('playsinline', true);
            video.setAttribute('autoplay', true);
            video.setAttribute('muted', true);
        }
    });

    Quagga.offDetected();

    Quagga.onDetected(function (result) {
        if (detectedOnce) return;
        const code = result?.codeResult?.code;
        if (!code) return;
        detectedOnce = true;
        Quagga.stop();
        if (navigator.vibrate) navigator.vibrate(200);

        input.value = code;
        closeScannerModal();
        form.submit();
    });
}

function stopScanner() {
    try {
        Quagga.stop();
    } catch (e) {}

    scannerRunning = false;
}
</script>


@endpush
</x-app-layout>