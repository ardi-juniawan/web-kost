<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Penyewa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Room Info -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Informasi Kamar</h3>
                    @if($room)
                        <div class="space-y-2">
                            <p><span class="text-gray-600">Nomor Kamar:</span> <span class="font-bold">{{ $room->room_number }}</span></p>
                            <p><span class="text-gray-600">Harga:</span> <span class="font-bold text-blue-600">Rp {{ number_format($room->price, 0, ',', '.') }} / bulan</span></p>
                            <p><span class="text-gray-600">Jatuh Tempo:</span> <span class="font-bold">Setiap tanggal {{ $tenant->payment_day }}</span></p>
                        </div>
                    @else
                        <p class="text-red-500">Anda belum dialokasikan ke kamar manapun. Silakan hubungi admin.</p>
                    @endif
                </div>

                <!-- Payment Form -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Konfirmasi Pembayaran</h3>
                    @if($room)
                        <form action="{{ route('tenant.payments.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <x-input-label for="amount" :value="__('Jumlah Bayar')" />
                                <x-text-input id="amount" name="amount" type="number" class="mt-1 block w-full" :value="old('amount', (int)$room->price)" required />
                            </div>
                            <div class="mb-4">
                                <x-input-label for="payment_date" :value="__('Tanggal Bayar')" />
                                <x-text-input id="payment_date" name="payment_date" type="date" class="mt-1 block w-full" :value="now()->format('Y-m-d')" required />
                            </div>
                            <div class="mb-4">
                                <x-input-label for="proof" :value="__('Bukti Pembayaran (Gambar)')" />
                                <input type="file" name="proof" id="proof" class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" required>
                                <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, Max 2MB</p>
                            </div>
                            <x-primary-button class="w-full justify-center">Kirim Konfirmasi</x-primary-button>
                        </form>
                    @else
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                            <div class="flex">
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        Form pembayaran belum tersedia karena Anda belum dialokasikan ke kamar manapun.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bank Accounts Info -->
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Informasi Rekening Pembayaran</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($accounts as $account)
                    <div class="border-l-4 border-blue-500 bg-blue-50 p-4 rounded-r shadow-sm">
                        <p class="text-sm text-gray-600 font-bold">{{ $account->bank_name }}</p>
                        <p class="text-xl font-mono text-gray-900 tracking-wider">{{ $account->account_number }}</p>
                        <p class="text-sm text-gray-600">a/n. {{ $account->account_holder_name }}</p>
                    </div>
                    @endforeach
                    @if($accounts->isEmpty())
                    <p class="text-gray-500 italic col-span-3">Belum ada informasi rekening. Hubungi admin.</p>
                    @endif
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Riwayat Pembayaran Terakhir</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($payments as $payment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $payment->payment_date }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $payment->status == 'approved' ? 'bg-green-100 text-green-800' : ($payment->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                                @if($payments->isEmpty())
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada riwayat pembayaran.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tenant.payments') }}" class="text-blue-600 hover:underline text-sm font-medium">Lihat Semua Riwayat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
