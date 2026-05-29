@extends('layout.app')

@section('content')

    <div class="container mt-4">
        <div class="card shadow border-0 rounded-3">

            <!-- Header -->
            <div class="card-header bg-danger text-white py-3">
                @if ($errors->any())
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <h4 class="mb-0">
                    Add Expense
                </h4>
            </div>

            <!-- Body -->
            <div class="card-body p-4">

                <form action="{{ route('expense.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- Expense Title -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Expense Title
                            </label>

                            <input type="text" name="expense_title" class="form-control"
                                placeholder="Enter expense title">

                        </div>
                        <!-- Expense Category -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Expense Category
                            </label>

                            <select name="category" class="form-control">

                                <option value="">
                                    Select Category
                                </option>

                                <option value="Electricity">
                                    Electricity
                                </option>

                                <option value="Salary">
                                    Salary
                                </option>

                                <option value="Maintenance">
                                    Maintenance
                                </option>

                                <option value="Transport">
                                    Transport
                                </option>
                                <option value="Basic-Utilities">
                                    Basic Utilities
                                </option>
                                <option value="Education">
                                    Education
                                </option>

                            </select>

                        </div>
                        <!-- Amount -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Amount
                            </label>

                            <input type="number" name="amount" class="form-control" placeholder="Enter amount">

                        </div>
                        <!-- Expense Date -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Expense Date
                            </label>

                            <input type="date" name="expense_date" class="form-control">

                        </div>
                    </div>
                    <!-- Button -->
                    <button type="submit" class="btn btn-danger px-4 py-2">
                        Save Expense
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
