@extends('layout.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0">
             @if ($errors->any())
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        <div class="card-header bg-primary text-white">
            <h4>Add Payroll</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('payroll.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Employee Name</label>
                    <input type="text" name="employee_name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Salary</label>
                    <input type="number" name="salary" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Bonus</label>
                    <input type="number" name="bonus" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Deduction</label>
                    <input type="number" name="deduction" class="form-control">
                </div>

                <button class="btn btn-primary px-4 py-2">
                    Save Payroll
                </button>

            </form>

        </div>

    </div>

</div>

@endsection