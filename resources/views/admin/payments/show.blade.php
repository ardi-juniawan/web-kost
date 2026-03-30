<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Penyewa</p>
                            <p class="text-lg">{{ $payment->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Nomor Kamar</p>
                            <p class="text-lg">{{ $payment->room->room_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Jumlah Bayar</p>
                            <p class="text-lg">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Tanggal Bayar</p>
                            <p class="text-lg">{{ $payment->payment_date }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Status</p>
                            <p class="text-lg">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $payment->status == 'approved' ? 'bg-green-100 text-green-800' : ($payment->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($payment->proof_path)
                    <div class="mb-6">
                        <p class="text-sm font-semibold text-gray-600 mb-2">Bukti Pembayaran</p>
                        <img src="{{ Storage::url($payment->proof_path) }}" alt="Bukti Pembayaran" class="max-w-full h-auto border rounded shadow">
                    </div>
                    @endif

                    <div class="flex space-x-4">
                        @if($payment->status == 'pending')
                        <form action="{{ route('admin.payments.approve', $payment) }}" method="POST">
                            @csrf
                            <x-primary-button class="bg-green-600 hover:bg-green-700">Setujui Pembayaran</x-primary-button>
                        </form>
                        
                        <div x-data="{ open: false }">
                            <button @click="open = true" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">Batalkan Pembayaran</button>
                            
                            <!-- Modal cancel -->
                            <div x-show="open" class="fixed z-10 inset-0 overflow-y-auto" style="display: none;">
                                <div class="flex items-center justify-center min-h-screen">
                                    <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
                                    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full p-6">
                                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Alasan Pembatalan</h3>
                                        <form action="{{ route('admin.payments.cancel', $payment) }}" method="POST">
                                            @csrf
                                            <textarea name="admin_note" rows="3" class="w-full border-gray-300 rounded shadow-sm" placeholder="Tulis alasan disini..."></textarea>
                                            <div class="mt-4 flex justify-end space-x-2">
                                                <button type="button" @click="open = false" class="text-gray-600 px-4 py-2">Batal</button>
                                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Konfirmasi Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <a href="{{ route('admin.payments.index') }}" class="text-gray-600 px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
