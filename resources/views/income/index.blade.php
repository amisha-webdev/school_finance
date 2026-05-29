@extends('layout.app')

@section('content')
    <div class="container mt-4">

        <div class="card shadow border-0">
          @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4>Income Listing</h4>

                <a href="{{ route('income.create') }}" class="btn btn-success">
                    Add Income
                </a>
            </div>


            <div class="card-body">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Student Name</th>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>


                    <tbody>

                        @foreach ($incomes as $income)
                            <tr>

                                <td>{{ $income->id }}</td>
                                <td>{{ $income->student_name }}</td>
                                <td>{{ $income->fee_type }}</td>
                                <td>₹ {{ $income->amount }}</td>
                                <td>{{ $income->payment_date }}</td>


                                <td>

                                    <div class="d-flex align-items-center gap-2">

                                        <a href="{{ route('income.edit', $income->id) }}" class="btn btn-primary btn-sm">
                                            Edit
                                        </a>


                                        <form action="{{ route('income.destroy', $income->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>
                                <td>
                                    <a href="{{ route('receipt.pdf', $income->id) }}" class="btn btn-success btn-sm">

                                        Download Receipt

                                    </a>
                                </td>




                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
