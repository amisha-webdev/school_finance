<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    // Show All Expenses
    public function index()
    {
        $expenses = Expense::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $expenses
        ]);
    }

    // Store Expense
    public function store(Request $request)
    {
        $request->validate([
            'expense_title' => 'required|string|max:255',
            'category'      => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'expense_date'  => 'required|date',
        ]);

        $expense = Expense::create([
            'expense_title' => $request->expense_title,
            'category'      => $request->category,
            'amount'        => $request->amount,
            'expense_date'  => $request->expense_date,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Expense Added Successfully',
            'data' => $expense
        ]);
    }

    // Single Expense
    public function show($id)
    {
        $expense = Expense::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $expense
        ]);
    }

    // Update Expense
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

        return response()->json([
            'status' => true,
            'message' => 'Expense Updated Successfully',
            'data' => $expense
        ]);
    }

    // Delete Expense
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        $expense->delete();

        return response()->json([
            'status' => true,
            'message' => 'Expense Deleted Successfully'
        ]);
    }
}