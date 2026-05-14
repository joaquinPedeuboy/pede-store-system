<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @stack('styles')

        <title>{{ config('app.name') }}</title>
        <link rel="icon" type="image/svg+xml" href="/favicon.io">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @if (session('success'))
                    <div 
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 3000)"
                        x-show="show"
                        class="m-4 rounded-3xl bg-green-100 border border-green-200 p-4 text-green-700 text-sm"
                    >
                        {{ session('success') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
            @stack('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {

                document.addEventListener('submit', function(e) {

                    const form = e.target;

                    if (!form.classList.contains('confirm-delete')) return;

                    e.preventDefault();

                    const name = form.dataset.name ?? 'este registro';
                    const title = `¿Eliminar ${name}?`;

                    Swal.fire({
                        title: title,
                        text: 'Esta acción no se puede deshacer.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    }).then((result) => {

                        if (result.isConfirmed) {
                            form.querySelector('button[type=submit]')?.setAttribute('disabled', true);
                            form.submit();
                        }

                    });

                });

            });
        </script>
    </body>

</html>
