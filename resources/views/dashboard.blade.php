@extends('layout.app')

@section('content')

<section class="page active" id="page-dashboard">

    <div class="page-content">

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-body">
                    <div class="stat-label">Total Income</div>
                    <div class="stat-value">
                        {{ $totalIncome }}
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-body">
                    <div class="stat-label">Total Expenses</div>
                    <div class="stat-value">
                        {{ $totalExpense }}
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-body">
                    <div class="stat-label">Total Payroll</div>
                    <div class="stat-value">
                        {{ $totalPayroll }}
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-body">
                    <div class="stat-label">Net Profit</div>
                    <div class="stat-value">
                        {{ $netProfit }}
                    </div>
                </div>
            </div>

        </div>

        <div style="margin-top:20px;">
            <a href="{{ route('financial.report') }}"
               class="btn btn-primary">

                Download Financial Report

            </a>
        </div>

    </div>

</section>

@endsection