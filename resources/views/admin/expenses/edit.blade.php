<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pengeluaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.expenses.update', $expense) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-4">
                        <x-input-label for="description" :value="__('Keterangan Pengeluaran')" />
                        <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" :value="old('description', $expense->description)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="amount" :value="__('Jumlah (Rp)')" />
                        <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" :value="old('amount', $expense->amount)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="expense_date" :value="__('Tanggal Pengeluaran')" />
                        <x-text-input id="expense_date" name="expense_date" type="date" class="mt-1 block w-full" :value="old('expense_date', $expense->expense_date)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('expense_date')" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
