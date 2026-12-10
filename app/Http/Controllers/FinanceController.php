<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        $business = auth()->user()->businesses()->firstOrFail();

        $payments = Payment::whereHas('appointment', function ($query) use ($business) {
            $query->where('business_id', $business->id);
        })
            ->with(['appointment.client', 'appointment.service', 'appointment.professional'])
            ->latest()
            ->paginate(15);

        $appointments = $business->appointments()
            ->whereDoesntHave('payments')
            ->with(['client', 'service', 'professional'])
            ->latest('date')
            ->get();

        $received = Payment::whereHas('appointment', function ($query) use ($business) {
            $query->where('business_id', $business->id);
        })->where('status', 'paid')->sum('amount');

        $pending = Payment::whereHas('appointment', function ($query) use ($business) {
            $query->where('business_id', $business->id);
        })->where('status', 'pending')->sum('amount');

        $expensesPaid = $business->expenses()
            ->where('status', 'paid')
            ->sum('amount');

        $expensesPending = $business->expenses()
            ->where('status', 'pending')
            ->sum('amount');

        $profit = $received - $expensesPaid;

        return view('finance.index', compact(
            'payments',
            'appointments',
            'received',
            'pending',
            'expensesPaid',
            'expensesPending',
            'profit'
        ));
    }

    public function store(Request $request)
    {
        $business = auth()->user()->businesses()->firstOrFail();

        $validated = $request->validate([
            'appointment_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:pix,cash,credit_card,debit_card,other'],
            'status' => ['required', 'in:pending,paid'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment = $business->appointments()
            ->findOrFail($validated['appointment_id']);

        $validated['payment_date'] = $validated['status'] === 'paid'
            ? now()
            : null;

        Payment::create($validated);

        return redirect()->route('finance.index')
            ->with('success', 'Pagamento registrado com sucesso!');
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $business = auth()->user()->businesses()->firstOrFail();

        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,refunded'],
        ]);

        $belongsToBusiness = $payment->appointment()
            ->where('business_id', $business->id)
            ->exists();

        abort_unless($belongsToBusiness, 403);

        $payment->update([
            'status' => $validated['status'],
            'payment_date' => $validated['status'] === 'paid'
                ? now()
                : $payment->payment_date,
        ]);

        return redirect()->route('finance.index')
            ->with('success', 'Status do pagamento atualizado!');
    }
}