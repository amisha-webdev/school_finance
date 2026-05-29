<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::latest()->get();

        return view('payroll.index', compact('payrolls'));
    }

    public function create()
    {
        return view('payroll.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_name' => 'required',
            'salary' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'deduction' => 'nullable|numeric',
        ]);

        $salary = $request->salary;
        $bonus = $request->bonus ?? 0;
        $deduction = $request->deduction ?? 0;

        $netSalary = $salary + $bonus - $deduction;

        Payroll::create([
            'employee_name' => $request->employee_name,
            'salary' => $salary,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'net_salary' => $netSalary,
        ]);

        return redirect()->route('payroll.index')
            ->with('success', 'Payroll Added Successfully');
    }

    public function edit(Payroll $payroll)
    {
        return view('payroll.edit', compact('payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'employee_name' => 'required',
            'salary' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'deduction' => 'nullable|numeric',
        ]);

        $salary = $request->salary;
        $bonus = $request->bonus ?? 0;
        $deduction = $request->deduction ?? 0;

        $netSalary = $salary + $bonus - $deduction;

        $payroll->update([
            'employee_name' => $request->employee_name,
            'salary' => $salary,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'net_salary' => $netSalary,
        ]);

        return redirect()->route('payroll.index')
            ->with('success', 'Payroll Updated Successfully');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return redirect()->route('payroll.index')
            ->with('success', 'Payroll Deleted Successfully');
    }
}
