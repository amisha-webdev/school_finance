<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Income;
use Barryvdh\DomPDF\Facade\Pdf;

class IncomeController extends Controller
{
    // Show All Income
    public function index()
    {
        $incomes = Income::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $incomes
        ]);
    }

    // Store Income
    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'fee_type'     => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $income = Income::create([
            'student_name' => $request->student_name,
            'fee_type'     => $request->fee_type,
            'amount'       => $request->amount,
            'payment_date' => $request->payment_date,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Income Added Successfully',
            'data' => $income
        ]);
    }

    // Single Income
    public function show($id)
    {
        $income = Income::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $income
        ]);
    }

    // Update Income
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'fee_type'     => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $income = Income::findOrFail($id);

        $income->update([
            'student_name' => $request->student_name,
            'fee_type'     => $request->fee_type,
            'amount'       => $request->amount,
            'payment_date' => $request->payment_date,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Income Updated Successfully',
            'data' => $income
        ]);
    }

    // Delete Income
    public function destroy($id)
    {
        $income = Income::findOrFail($id);

        $income->delete();

        return response()->json([
            'status' => true,
            'message' => 'Income Deleted Successfully'
        ]);
    }

 
}