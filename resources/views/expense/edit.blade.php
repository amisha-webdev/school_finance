@extends('layout.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0 rounded-3">

        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">Edit Expense</h4>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('expense.update', $expense->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- Expense Title -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Expense Title
                        </label>

                        <input type="text"
                               name="expense_title"
                               class="form-control"
                               value="{{ $expense->expense_title }}">

                    </div>

                    <!-- Category -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Expense Category
                        </label>

                        <select name="category" class="form-control">

                            <option value="Electricity"
                                {{ $expense->category == 'Electricity' ? 'selected' : '' }}>
                                Electricity
                            </option>

                            <option value="Salary"
                                {{ $expense->category == 'Salary' ? 'selected' : '' }}>
                                Salary
                            </option>

                            <option value="Maintenance"
                                {{ $expense->category == 'Maintenance' ? 'selected' : '' }}>
                                Maintenance
                            </option>

                            <option value="Transport"
                                {{ $expense->category == 'Transport' ? 'selected' : '' }}>
                                Transport
                            </option>

                            <option value="Basic-Utilities"
                                {{ $expense->category == 'Basic-Utilities' ? 'selected' : '' }}>
                                Basic Utilities
                            </option>

                            <option value="Education"
                                {{ $expense->category == 'Education' ? 'selected' : '' }}>
                                Education
                            </option>

                        </select>

                    </div>

                    <!-- Amount -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Amount
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               value="{{ $expense->amount }}">

                    </div>

                    <!-- Date -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Expense Date
                        </label>

                        <input type="date"
                               name="expense_date"
                               class="form-control"
                               value="{{ $expense->expense_date }}">

                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary px-4 py-2">

                    Update Expense

                </button>

            </form>

        </div>

    </div>

</div>

@endsection