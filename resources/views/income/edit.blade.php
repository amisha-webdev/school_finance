@extends('layout.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0 rounded-3">

        <!-- Header -->
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">
                Edit Income
            </h4>
        </div>

        <!-- Body -->
        <div class="card-body p-4">

            <form action="{{ route('income.update', $income->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- Student Name -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Student Name
                        </label>

                        <input type="text"
                               name="student_name"
                               class="form-control"
                               value="{{ $income->student_name }}">

                    </div>

                    <!-- Fee Type -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Fee Type
                        </label>

                        <select name="fee_type"
                                class="form-control">

                            <option value="Tuition Fee"
                                {{ $income->fee_type == 'Tuition Fee' ? 'selected' : '' }}>
                                Tuition Fee
                            </option>

                            <option value="Exam Fee"
                                {{ $income->fee_type == 'Exam Fee' ? 'selected' : '' }}>
                                Exam Fee
                            </option>

                            <option value="Library Fee"
                                {{ $income->fee_type == 'Library Fee' ? 'selected' : '' }}>
                                Library Fee
                            </option>

                            <option value="Admission Fee"
                                {{ $income->fee_type == 'Admission Fee' ? 'selected' : '' }}>
                                Admission Fee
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
                               value="{{ $income->amount }}">

                    </div>

                    <!-- Payment Date -->
                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-semibold">
                            Payment Date
                        </label>

                        <input type="date"
                               name="payment_date"
                               class="form-control"
                               value="{{ $income->payment_date }}">

                    </div>

                </div>

                <!-- Button -->
                <button type="submit"
                        class="btn btn-primary px-4 py-2">

                    Update Income

                </button>

            </form>

        </div>

    </div>

</div>

@endsection