<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Rekening') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.bank-accounts.update', $bankAccount) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-4">
                        <x-input-label for="bank_name" :value="__('Nama Bank')" />
                        <x-text-input id="bank_name" name="bank_name" type="text" class="mt-1 block w-full" :value="old('bank_name', $bankAccount->bank_name)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('bank_name')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="account_number" :value="__('Nomor Rekening')" />
                        <x-text-input id="account_number" name="account_number" type="text" class="mt-1 block w-full" :value="old('account_number', $bankAccount->account_number)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('account_number')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="account_holder_name" :value="__('Atas Nama (Nama Pemilik)')" />
                        <x-text-input id="account_holder_name" name="account_holder_name" type="text" class="mt-1 block w-full" :value="old('account_holder_name', $bankAccount->account_holder_name)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('account_holder_name')" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
