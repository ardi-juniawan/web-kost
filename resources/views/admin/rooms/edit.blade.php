<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kamar') }} : {{ $room->room_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.rooms.update', $room) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-4">
                        <x-input-label for="room_number" :value="__('Nomor Kamar')" />
                        <x-text-input id="room_number" name="room_number" type="text" class="mt-1 block w-full" :value="old('room_number', $room->room_number)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('room_number')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="price" :value="__('Harga Per Bulan')" />
                        <x-text-input id="price" name="price" type="number" class="mt-1 block w-full" :value="old('price', (int)$room->price)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('price')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="user_id" :value="__('Penghuni (Opsional)')" />
                        <select name="user_id" id="user_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                            <option value="">- Belum ada penghuni -</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ old('user_id', $room->user_id) == $tenant->id ? 'selected' : '' }}>{{ $tenant->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('user_id')" />
                        <p class="mt-1 text-xs text-gray-500">* Status kamar akan otomatis menyesuaikan (Terisi/Tersedia).</p>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="description" :value="__('Deskripsi')" />
                        <textarea name="description" id="description" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">{{ old('description', $room->description) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
