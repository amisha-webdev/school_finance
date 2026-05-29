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
            <h4>Expense Listing</h4>

            <a href="{{ route('expense.create') }}"
               class="btn btn-danger">
               Add Expense
            </a>
        </div>


        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th>Id</th>
                        <th>Expense Title</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Expense Date</th>
                        <th>Action</th>
                    </tr>
                </thead>


                <tbody>

                    @foreach($expenses as $expense)
                    <tr>

                        <td>{{ $expense->id }}</td>
                        <td>{{ $expense->expense_title }}</td>
                        <td>{{ $expense->category }}</td>
                        <td>₹ {{ $expense->amount }}</td>
                        <td>{{ $expense->expense_date }}</td>

                        <td>

                            <a href="{{ route('expense.edit',$expense->id) }}"
                               class="btn btn-primary btn-sm">
                               Edit
                            </a>


                               <form action="{{ route('expense.destroy',$expense->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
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