<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->paginate(10);
        return view('expense.index', compact('expenses'));
    }

    public function create()
    {
        return view('expense.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_title' => 'required|string|max:255',
            'category'     => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date',
        ]);

        $expense = Expense::create([
            'expense_title'   => $request->expense_title,
            'category'       => $request->category,
            'amount'         => $request->amount,
            'expense_date'   => $request->expense_date,
            // 'receipt_number' => 'RCP-' . strtoupper(uniqid()),
        ]);


        return redirect()->route('expense.index')
            ->with('success', 'Expense added successfully!');
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        return view('expense.edit', compact('expense'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'expense_title' => 'required|string|max:255',
            'category'      => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'expense_date'  => 'required|date',
        ]);

        $expense = Expense::findOrFail($id);

        $expense->update([
            'expense_title' => $request->expense_title,
            'category'      => $request->category,
            'amount'        => $request->amount,
            'expense_date'  => $request->expense_date,
        ]);

        return redirect()->route('expense.index')
            ->with('success', 'Expense updated successfully!');
    }
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        $expense->delete();

        return redirect()->route('expense.index')
            ->with('success', 'Expense deleted successfully!');
    }
}
