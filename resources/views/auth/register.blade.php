<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Criar conta no AgendaOne
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Cadastre sua conta e sua empresa.
            </p>
        </div>

        <h3 class="font-semibold text-gray-700 mb-4">
            Dados do proprietário
        </h3>

        <div class="mb-4">
            <x-input-label for="name" value="Nome completo" />

            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="email" value="E-mail de acesso" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="password" value="Senha" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-6">
            <x-input-label for="password_confirmation" value="Confirmar senha" />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
            />
        </div>

        <hr class="my-6">

        <h3 class="font-semibold text-gray-700 mb-4">
            Dados da empresa
        </h3>

        <div class="mb-4">
            <x-input-label for="business_name" value="Nome da empresa" />

            <x-text-input
                id="business_name"
                class="block mt-1 w-full"
                type="text"
                name="business_name"
                :value="old('business_name')"
                required
            />

            <x-input-error :messages="$errors->get('business_name')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="business_email" value="E-mail comercial" />

            <x-text-input
                id="business_email"
                class="block mt-1 w-full"
                type="email"
                name="business_email"
                :value="old('business_email')"
            />

            <x-input-error :messages="$errors->get('business_email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="business_phone" value="Telefone / WhatsApp" />

            <x-text-input
                id="business_phone"
                class="block mt-1 w-full"
                type="text"
                name="business_phone"
                :value="old('business_phone')"
            />
        </div>

        <div class="mb-4">
            <x-input-label for="business_document" value="CPF ou CNPJ" />

            <x-text-input
                id="business_document"
                class="block mt-1 w-full"
                type="text"
                name="business_document"
                :value="old('business_document')"
            />
        </div>

        <div class="mb-6">
            <x-input-label for="business_address" value="Endereço" />

            <x-text-input
                id="business_address"
                class="block mt-1 w-full"
                type="text"
                name="business_address"
                :value="old('business_address')"
            />
        </div>

        <div class="flex items-center justify-between mb-4">
            <a
                class="text-sm text-gray-600 underline hover:text-gray-900"
                href="{{ route('login') }}"
            >
                Já possui uma conta?
            </a>
        </div>

        <x-primary-button class="w-full justify-center">
            Criar minha conta e empresa
        </x-primary-button>

    </form>

</x-guest-layout>