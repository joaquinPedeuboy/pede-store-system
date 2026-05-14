<x-guest-layout>

    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-800">
            Recuperar contraseña
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label 
                for="email" 
                :value="__('Email')" 
            />

            <x-text-input
                id="email"
                class="block mt-1 w-full rounded-lg"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                placeholder="correo@ejemplo.com"
            />

            <x-input-error 
                :messages="$errors->get('email')" 
                class="mt-2" 
            />
        </div>

        <div>
            <x-primary-button class="w-full justify-center py-3">
                Enviar enlace
            </x-primary-button>
        </div>
    </form>

</x-guest-layout>