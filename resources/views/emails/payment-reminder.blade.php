<x-mail::message>
# Halo {{ $name }},

Kami ingin mengingatkan bahwa sesuai kesepakatan, jadwal pembayaran sewa kost Anda adalah setiap tanggal **{{ $paymentDay }}**.

Mohon untuk segera melakukan pembayaran ke rekening yang terdaftar di dashboard dan mengunggah bukti pembayarannya.

<x-mail::button :url="route('login')">
Buka Dashboard Kost
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
