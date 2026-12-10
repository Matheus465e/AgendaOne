<?php
namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ExpenseController extends Controller
{
    private function business()
    {
        return Auth::user()->businesses()->firstOrFail();
    }

    public function index()
    {
        $business = $this->business();

        $expenses = $business->expenses()
            ->latest('expense_date')
            ->get();

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $this->business();

        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $business = $this->business();

        $validated = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                'in:rent,water,electricity,internet,supplies,maintenance,salaries,taxes,other'
            ],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'payment_method' => [
                'required',
                'in:pix,cash,credit_card,debit_card,other'
            ],
            'status' => ['required', 'in:pending,paid'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $business->expenses()->create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Despesa cadastrada com sucesso!');
    }

    public function destroy(Expense $expense)
    {
        $business = $this->business();

        abort_unless(
            $expense->business_id === $business->id,
            404
        );

        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Despesa excluída com sucesso!');
    }
}
