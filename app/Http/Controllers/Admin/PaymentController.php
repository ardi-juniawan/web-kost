<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['user', 'room'])->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        $payment->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Pembayaran disetujui.');
    }

    public function cancel(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => 'cancelled',
            'admin_note' => $request->admin_note
        ]);
        return redirect()->back()->with('success', 'Pembayaran dibatalkan.');
    }
}
