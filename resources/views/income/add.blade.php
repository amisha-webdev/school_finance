@extends('layout.app')

@section('content')

    <div class="container mt-4">

        <div class="card shadow border-0 rounded-3">
            @if ($errors->any())
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <!-- Header -->
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0">
                    Add Income
                </h4>
            </div>



            <!-- Body -->
            <div class="card-body p-4">

                <form action="{{ route('income.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- Student Name -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Student Name
                            </label>

                            <input type="text" name="student_name" class="form-control" placeholder="Enter student name">

                        </div>



                        <!-- Fee Type -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Fee Type
                            </label>

                            <select name="fee_type" class="form-control">

                                <option value="">
                                    Select Fee Type
                                </option>

                                <option value="Tuition Fee">
                                    Tuition Fee
                                </option>

                                <option value="Exam Fee">
                                    Exam Fee
                                </option>

                                <option value="Library Fee">
                                    Library Fee
                                </option>

                                <option value="Admission Fee">
                                    Admission Fee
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



                        <!-- Payment Date -->
                        <div class="col-md-6 mb-4">

                            <label class="form-label fw-semibold">
                                Payment Date
                            </label>

                            <input type="date" name="payment_date" class="form-control">

                        </div>

                    </div>



                    <!-- Button -->
                    <button type="submit" class="btn btn-primary px-4 py-2">

                        Save Income

                    </button>

                </form>

            </div>

        </div>

    </div>

@endsection
