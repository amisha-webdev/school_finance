@extends('layout.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0">

        <div class="card-header  text-dark">
            <h4>Edit Payroll</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('payroll.update',$payroll->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Employee Name</label>
                    <input type="text" 
                           name="employee_name"
                           value="{{ $payroll->employee_name }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Salary</label>
                    <input type="number"
                           name="salary"
                           value="{{ $payroll->salary }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Bonus</label>
                    <input type="number"
                           name="bonus"
                           value="{{ $payroll->bonus }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Deduction</label>
                    <input type="number"
                           name="deduction"
                           value="{{ $payroll->deduction }}"
                           class="form-control">
                </div>

                <button class="btn btn-primary">
                    Update Payroll
                </button>

            </form>

        </div>

    </div>

</div>

@endsection