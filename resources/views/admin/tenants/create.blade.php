<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Penyewa Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.tenants.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input-label for="name" :value="__('Nama Lengkap')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="whatsapp" :value="__('Nomor WhatsApp')" />
                        <x-text-input id="whatsapp" name="whatsapp" type="text" class="mt-1 block w-full" :value="old('whatsapp')" required placeholder="Contoh: 08123456789" />
                        <x-input-error class="mt-2" :messages="$errors->get('whatsapp')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="password" :value="__('Password (Untuk Login)')" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="payment_day" :value="__('Tanggal Jatuh Tempo Pembayaran')" />
                        <x-text-input id="payment_day" name="payment_day" type="number" min="1" max="31" class="mt-1 block w-full" :value="old('payment_day')" required />
                        <p class="text-xs text-gray-500 mt-1">Sesuai kesepakatan bersama (misal: tiap tanggal 5)</p>
                        <x-input-error class="mt-2" :messages="$errors->get('payment_day')" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>{{ __('Daftarkan Penyewa') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
