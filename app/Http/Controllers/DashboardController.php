<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller

{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')
                ->with('error', 'Faça login para acessar o painel.');
        }

        $business = $user->businesses()->first();

        if (!$business) {
            abort(403, 'Nenhuma empresa cadastrada para este usuário.');
        }

        $totalExpenses = Expense::where('business_id', $business->id)
            ->sum('amount');

        $paidExpenses = Expense::where('business_id', $business->id)
            ->where('status', 'paid')
            ->sum('amount');

        $pendingExpenses = Expense::where('business_id', $business->id)
            ->where('status', 'pending')
            ->sum('amount');

        $totalRevenue = Payment::whereHas('appointment', function ($query) use ($business) {
            $query->where('business_id', $business->id);
        })
            ->where('status', 'paid')
            ->sum('amount');

        $balance = $totalRevenue - $paidExpenses;

        return view('dashboard.index', compact(
            'business',
            'totalRevenue',
            'totalExpenses',
            'paidExpenses',
            'pendingExpenses',
            'balance'
        ));
    }
}
