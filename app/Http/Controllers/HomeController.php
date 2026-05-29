<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Income;
use App\Models\Payroll;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    private function getFinancialData()
    {
        $totalIncome   = Income::sum('amount');
        $totalExpense  = Expense::sum('amount');
        $totalPayroll  = Payroll::sum('net_salary');

        $netProfit = $totalIncome - ($totalExpense + $totalPayroll);

        return compact(
            'totalIncome',
            'totalExpense',
            'totalPayroll',
            'netProfit'
        );
    }

    public function index()
    {
        $data = $this->getFinancialData();

        return view('dashboard', $data);
    }

    public function financialReport()
    {
        $data = $this->getFinancialData();

        $pdf = Pdf::loadView('pdf.financial-report', $data);

        return $pdf->download('financial-report.pdf');
    }
}
