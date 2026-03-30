<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Room;
use App\Models\BankAccount;

class DashboardController extends Controller
{
    public function index()
    {
        $tenant = auth()->user();
        $room = $tenant->room;
        $payments = $tenant->payments()->latest()->take(5)->get();
        $accounts = BankAccount::all();
        return view('tenant.dashboard', compact('tenant', 'room', 'payments', 'accounts'));
    }

    public function payments()
    {
        $payments = auth()->user()->payments()->latest()->get();
        $accounts = BankAccount::all();
        return view('tenant.payments.index', compact('payments', 'accounts'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'proof' => 'required|image|max:2048',
        ]);

        $room = auth()->user()->room;
        if (!$room) {
            return redirect()->back()->with('error', 'Anda belum memiliki kamar.');
        }

        $path = $request->file('proof')->store('proofs', 'public');

        Payment::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'amount' => $request->amount,
            'status' => 'pending',
            'payment_date' => $request->payment_date,
            'proof_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Konfirmasi pembayaran berhasil dikirim.');
    }
}
