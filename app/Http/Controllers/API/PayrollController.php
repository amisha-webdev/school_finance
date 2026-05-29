<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    // Show All Payroll
    public function index()
    {
        $payrolls = Payroll::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $payrolls
        ]);
    }

    // Store Payroll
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

        $payroll = Payroll::create([
            'employee_name' => $request->employee_name,
            'salary' => $salary,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'net_salary' => $netSalary,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Payroll Added Successfully',
            'data' => $payroll
        ]);
    }

    // Single Payroll
    public function show($id)
    {
        $payroll = Payroll::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $payroll
        ]);
    }

    // Update Payroll
    public function update(Request $request, $id)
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

        $payroll = Payroll::findOrFail($id);

        $payroll->update([
            'employee_name' => $request->employee_name,
            'salary' => $salary,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'net_salary' => $netSalary,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Payroll Updated Successfully',
            'data' => $payroll
        ]);
    }

    // Delete Payroll
    public function destroy($id)
    {
        $payroll = Payroll::findOrFail($id);

        $payroll->delete();

        return response()->json([
            'status' => true,
            'message' => 'Payroll Deleted Successfully'
        ]);
    }
}