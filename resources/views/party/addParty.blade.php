@extends('layout.app')

@section('content')
    <style>
        .form-card {

            background: white;

            padding: 30px;

            border-radius: 5px;

            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);

        }

        .section-title {

            font-size: 24px;

            font-weight: 600;

            margin-bottom: 25px;

            color: #333;

        }

        .form-title {

            font-size: 15px;

            font-weight: 600;

            margin-bottom: 25px;

            color: #444;

        }

        .custom-input {

            border: none !important;

            border-bottom: 1px solid #ddd !important;

            border-radius: 0 !important;

            padding-left: 0;

            background: transparent !important;

            box-shadow: none !important;

        }

        .custom-input:focus {

            border-color: #3b82f6 !important;

        }

        label {

            font-size: 14px;

            color: #666;

            margin-bottom: 8px;

        }
        .btn-submit:hover {

            background: #3555ea;

        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">



    <div class="midde_cont">

        <div class="container-fluid p-4">

            <div class="section-title">

                ADD CLIENTS

            </div>

            <div class="form-card">

                <!-- BASIC INFO -->
                @if (@session('status'))
                    <script>
                        Swal.fire({
                            title: "Good job!",
                            text: "{{ session('status') }}",
                            icon: "success"
                        });
                    </script>
                @endif

                @if (count($errors))
                    <div class="alert alert-danger">
                        <strong>Validation Error</strong>
                        <ul>
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-title">

                    BASIC INFO

                </div>
                <form class="needs-validation" method="POST" action="{{ route('create-party') }}">
                    @csrf

                    <div class="row">

                        <div class="col-md-4 mb-4">

                            <label>
                                Type
                            </label>

                            <select class="form-select custom-input" name="party_type">

                                <option value="">
                                    Please Select One
                                </option>

                                <option value="client">
                                    Client
                                </option>

                                <option value="vendor">
                                    Vendor
                                </option>

                                <option value="employee">
                                    Employee
                                </option>

                            </select>

                        </div>

                        <div class="col-md-4 mb-4">

                            <label>
                                Full Name
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter client's full name"
                                name="full_name">

                        </div>

                        <div class="col-md-4 mb-4">

                            <label>
                                Phone/Mobile Number
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter phone/mobile number"
                                name="phone_no">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12 mb-4">

                            <label>
                                Address
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter Address"
                                name="address">

                        </div>

                    </div>

                    <!-- BANK DETAILS -->

                    <div class="form-title mt-4">

                        BANK DETAILS

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-4">

                            <label>
                                Account Holder Name
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter Account Holder name"
                                name="account_holder_name">

                        </div>

                        <div class="col-md-4 mb-4">

                            <label>
                                Account Number
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter Account Number"
                                name="account_no">

                        </div>

                        <div class="col-md-4 mb-4">

                            <label>
                                Bank Name
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter Bank Name"
                                name="bank_name">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-4">

                            <label>
                                IFSC Code
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter IFSC Code"
                                name="ifsc_code">

                        </div>

                        <div class="col-md-4 mb-4">

                            <label>
                                ZIP Code
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter ZIP Code"
                                name="zip_code">

                        </div>

                        <div class="col-md-4 mb-4">

                            <label>
                                State
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter State"
                                name="state">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-4">

                            <label>
                                Branch
                            </label>

                            <input type="text" class="form-control custom-input" placeholder="Enter Branch"
                                name="branch">

                        </div>

                    </div>

                    <!-- BUTTON -->

                    <div class="text-end mt-3">

                        <button type="submit" class="btn btn-primary">

                            SUBMIT

                        </button>
                        <button type="reset" class="btn btn-light">RESET</button>


                    </div>
                </form>
            </div>



        </div>

    </div>
@endsection
