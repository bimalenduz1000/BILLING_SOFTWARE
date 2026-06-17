@extends('layout.app')

@section('content')
    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f6f8;
            padding: 30px;
        }

        .page-title {

            font-size: 34px;

            font-weight: 700;

            margin-bottom: 25px;

            color: #333;

        }

        .card-box {

            background: white;

            border-radius: 5px;

            padding: 25px;

            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);

        }

        .btn-purple {

            background: #6f42c1;

            color: white;

            border: none;

            padding: 10px 18px;

            border-radius: 4px;

            font-size: 14px;

        }

        .btn-purple:hover {

            background: #5b32a3;

        }

        table {

            width: 100%;

        }

        table th {

            background: #fafafa;

            font-size: 14px;

            color: #555;

        }

        table td {

            vertical-align: middle;

            font-size: 14px;

        }

        .dropdown-menu {

            border: none;

            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);

        }

        .billing-info {

            line-height: 30px;

        }

        .nrf{
            text-align: center !important;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('status'))
        <script>
            Swal.fire({
                title: "Success!",
                text: "{{ session('status') }}",
                icon: "success"
            });
        </script>
    @endif

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="page-title">

            MANAGE BILLS

        </div>

        <div class="card-box">

            <!-- TOP SECTION -->

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h4 class="fw-semibold">

                    MANAGE BILLS

                </h4>

                <a href="new_bill.html">

                    <button class="btn-purple">

                        <i class="fa-solid fa-circle-plus"></i>

                        Create New Bill

                    </button>

                </a>

            </div>

            <!-- FILTER -->

            <div class="d-flex justify-content-between mb-3">

                <div>

                    <label>
                        Show
                    </label>

                    <select class="form-select d-inline-block" style="width:90px;">

                        <option>
                            10
                        </option>

                        <option>
                            25
                        </option>

                    </select>

                    entries

                </div>

                <div>

                    <label>
                        Search:
                    </label>

                    <input type="text" class="form-control d-inline-block" style="width:180px;">

                </div>

            </div>

            <!-- TABLE -->

            <div class="table-responsive">

                <table class="table table-bordered align-middle">


                    <thead>

                        <tr>

                            <th>
                                Invoice Details
                            </th>

                            <th>
                                Item Details
                            </th>

                            <th>
                                Billing Info
                            </th>

                            <th>
                                Declaration
                            </th>

                            <th>
                                Action
                            </th>


                        </tr>

                    </thead>

                    <tbody>
                        @if(count($GSTRecord))
                        @foreach ($GSTRecord as $bill)
                            <tr>

                                <td>
                                    Party : {{ $bill->party->full_name ?? 'N/A' }}
                                    <br>
                                    Date : {{ $bill->invoice_date }}
                                    <br>
                                    Invoice No : {{ $bill->invoice_no }}
                                </td>

                                <td>
                                    Description: {{ $bill->item_description }}
                                    <br>
                                    Item Price: {{ $bill->total_amount }}
                                </td>

                                <td>
                                    CGST({{ $bill->cgst_rate }}%) : {{ $bill->cgst_amount }}
                                    <br>
                                    SGST({{ $bill->sgst_rate }}%) : {{ $bill->sgst_amount }}
                                    <br>
                                    IGST({{ $bill->igst_rate }}%) : {{ $bill->igst_amount }}
                                    <br>
                                    Total Tax : {{ $bill->tax_amount }}
                                    <br>
                                    Net Amount : {{ $bill->net_amount }}
                                </td>

                                <td>

                                    {{ $bill->declaration }}

                                </td>


                                <td>

                                    <!-- ACTION -->

                                    <div class="dropdown">

                                        <button class="btn btn-light" data-bs-toggle="dropdown">

                                            <i class="fa-solid fa-ellipsis"></i>

                                        </button>

                                        <ul class="dropdown-menu">

                                            <li>

                                                <a class="dropdown-item" href="#">

                                                    <i class="fa-solid fa-eye me-2"></i>

                                                    View

                                                </a>

                                            </li>

                                            <li>

                                                <a class="dropdown-item" href="#" onclick="window.print()">

                                                    <i class="fa-solid fa-print me-2"></i>

                                                    Print

                                                </a>

                                            </li>

                                            <li>

                                                <a class="dropdown-item text-danger" href="{{ route('deleteBill' , ['gst_bills', $bill->id]) }}">

                                                    <i class="fa-solid fa-trash me-2"></i>

                                                    Delete

                                                </a>

                                            </li>

                                        </ul>

                                    </div>

                                </td>

                            </tr>
                    </tbody>
                    @endforeach
                    @else
                    <td colspan="5" class="nrf"><b><i>No Record Found</i></b></td>
                    @endif
                </table>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
