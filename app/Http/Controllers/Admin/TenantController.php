<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentReminder;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = User::whereRole('tenant')->with('room')->get();
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('admin.tenants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'whatsapp' => 'required|string|max:20',
            'password' => 'required|string|min:8',
            'payment_day' => 'required|integer|min:1|max:31',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'password' => Hash::make($validated['password']),
            'role' => 'tenant',
            'payment_day' => $validated['payment_day'],
        ]);

        return redirect()->route('admin.tenants.index')->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function edit(User $tenant)
    {
        return view('admin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, User $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$tenant->id,
            'whatsapp' => 'required|string|max:20',
            'payment_day' => 'required|integer|min:1|max:31',
            'password' => 'nullable|string|min:8',
        ]);

        $tenant->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'payment_day' => $validated['payment_day'],
        ]);

        if ($request->filled('password')) {
            $tenant->update(['password' => Hash::make($validated['password'])]);
        }

        return redirect()->route('admin.tenants.index')->with('success', 'Penyewa berhasil diperbarui.');
    }

    public function destroy(User $tenant)
    {
        // Unset room for this tenant if any
        if($tenant->room) {
            $tenant->room->update(['user_id' => null, 'status' => 'tersedia']);
        }
        
        $tenant->delete();
        return redirect()->route('admin.tenants.index')->with('success', 'Penyewa berhasil dihapus.');
    }

    public function notify(User $tenant)
    {
        Mail::to($tenant->email)->send(new PaymentReminder($tenant));

        return redirect()->back()->with('success', 'Email pengingat telah dikirim ke ' . $tenant->email);
    }
}
