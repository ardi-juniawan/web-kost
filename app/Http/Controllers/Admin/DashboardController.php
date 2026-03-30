<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $months = [];
        $incomeData = [];
        $expenseData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');
            $months[] = $monthName;

            $income = \App\Models\Payment::whereStatus('approved')
                ->whereYear('payment_date', $date->year)
                ->whereMonth('payment_date', $date->month)
                ->sum('amount');
            
            $expense = \App\Models\Expense::whereYear('expense_date', $date->year)
                ->whereMonth('expense_date', $date->month)
                ->sum('amount');

            $incomeData[] = $income;
            $expenseData[] = $expense;
        }

        $stats = [
            'total_rooms' => \App\Models\Room::count(),
            'occupied_rooms' => \App\Models\Room::where('status', 'terisi')->count(),
            'total_tenants' => \App\Models\User::whereRole('tenant')->count(),
            'pending_payments' => \App\Models\Payment::whereStatus('pending')->count(),
        ];

        return view('admin.dashboard', compact('months', 'incomeData', 'expenseData', 'stats'));
    }
}
