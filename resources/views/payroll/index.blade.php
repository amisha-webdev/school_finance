@extends('layout.app')

@section('content')
    <div class="container mt-4">

        <div class="card shadow border-0">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-header bg-dark text-white d-flex justify-content-between">

                <h4>Payroll Listing</h4>

                <a href="{{ route('payroll.create') }}" class="btn btn-success">
                    Add Payroll
                </a>

            </div>

            <div class="card-body">



                <table class="table table-bordered">

                    <thead class="table-light">

                        <tr>
                            <th>ID</th>
                            <th>Employee</th>
                            <th>Salary</th>
                            <th>Bonus</th>
                            <th>Deduction</th>
                            <th>Net Salary</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($payrolls as $payroll)
                            <tr>

                                <td>{{ $payroll->id }}</td>
                                <td>{{ $payroll->employee_name }}</td>
                                <td>{{ $payroll->salary }}</td>
                                <td>{{ $payroll->bonus }}</td>
                                <td>{{ $payroll->deduction }}</td>
                                <td>{{ $payroll->net_salary }}</td>

                                <td>

                                    <a href="{{ route('payroll.edit', $payroll->id) }}" class="btn btn-primary btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('payroll.destroy', $payroll->id) }}" method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
