<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::latest()->paginate(10);
        return view('income.index', compact('incomes'));
    }

    public function create()
    {
        return view('income.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'fee_type'     => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $income = Income::create([
            'student_name'   => $request->student_name,
            'fee_type'       => $request->fee_type,
            'amount'         => $request->amount,
            'payment_date'   => $request->payment_date,
        ]);

        return redirect()->route('income.index')->with('success', 'Income Added Successfully');
    }

    public function receipt($id)
    {
        $income = Income::findOrFail($id);
        $pdf = Pdf::loadView('pdf.receipt', compact('income'));
        return $pdf->stream('fee-receipt-' . $income->receipt_number . '.pdf');
    }

    public function edit($id)
    {
        $income = Income::findOrFail($id);

        return view('income.edit', compact('income'));
    }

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

        return redirect()->route('income.index')
            ->with('success', 'Income updated successfully!');
    }

    public function destroy($id)
    {
        $income = Income::findOrFail($id);
        $income->delete();
        return redirect()->route('income.index')
            ->with('success', 'Income deleted successfully!');
    }
}
