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

        .custom-table {

            border: 1px solid #ca9191;

        }

        .custom-table th {

            background: #fafafa;

            border: 1px solid #ececec !important;

            padding: 16px;

            font-size: 14px;

            font-weight: 600;

            color: #555;

        }

        .custom-table td {

            border: 1px solid #ececec !important;

            padding: 18px 16px;

            font-size: 14px;

            color: #444;

        }

        .card-box {

            background: white;

            border-radius: 6px;

            padding: 35px;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);

        }

        .btn-purple {

            background: #6f42c1;

            color: white;

            border: none;

            padding: 11px 20px;

            border-radius: 5px;

            font-size: 14px;

            font-weight: 500;

        }

        .btn-purple:hover {

            background: #5b32a3;

        }

        .page-title {

            font-size: 48px;

            font-weight: 700;

            margin-bottom: 30px;

            color: #2d3448;

        }

        .main-content {

            padding: 40px;

        }

        .dropdown .btn-light {

            background: #f8f9fa !important;

            border: 1px solid #000000 !important;

            color: #333 !important;

            width: 40px;

            height: 40px;

            display: flex;

            align-items: center;

            justify-content: center;

            margin-left: 20px;

        }

        .dropdown .btn-light i {

            color: #333 !important;

            font-size: 16px;

        }

        .actionclass {
            margin-right: 10px;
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

    @if (session('deleted'))
        <script>
            Swal.fire({
                title: "Success!",
                text: "{{ session('deleted') }}",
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

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="page-title">

            MANAGE CLIENTS

        </div>

        <div class="card-box">

            <!-- TOP SECTION -->

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h4 class="fw-semibold">

                    MANAGE CLIENTS

                </h4>

                <a href="new_party.html">

                    <button class="btn-purple">

                        <i class="fa-solid fa-circle-plus"></i>

                        Add Client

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

                <table class="table align-middle custom-table">


                    <thead>

                        <tr>

                            <th>
                                S.No.
                            </th>

                            <th>
                                Client Type
                            </th>

                            <th>
                                Client Info
                            </th>

                            <th>
                                Bank Details
                            </th>


                            <th>
                                Created At
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>
                        @if (count($parties))
                            @foreach ($parties as $key => $parties)
                                <tr>

                                    <td>
                                        <b>{{ $key + 1 }}</b>
                                    </td>

                                    <td>
                                        <span class="badge badge-info">{{ strtoupper($parties->party_type) }}</span>
                                    </td>

                                    <td>
                                        <strong>
                                            Name :
                                        </strong>

                                        {{ $parties->full_name }}

                                        <br>

                                        <strong>
                                            Phone :
                                        </strong>

                                        {{ $parties->phone_no }}
                                        <br>
                                        <strong>
                                            Address :
                                        </strong>
                                        {{ $parties->address }} , {{ $parties->state }}
                                        <br>
                                        <strong>
                                            Pin Code :
                                        </strong>
                                        {{ $parties->zip_code }}
                                    </td>

                                    <td>
                                        <strong>
                                            Account Holder's Name :
                                        </strong>

                                        {{ $parties->account_holder_name }}

                                        <br>

                                        <strong>
                                            Account No. :
                                        </strong>

                                        {{ $parties->account_no }}

                                        <br>

                                        <strong>
                                            IFSC Code :
                                        </strong>

                                        {{ $parties->ifsc_code }}
                                        <br>

                                        <strong>
                                            Branch :
                                        </strong>

                                        {{ $parties->branch }}


                                    </td>

                                    <td>
                                        {{ $parties->created_at }}
                                    </td>

                                    <td>

                                        <!-- ACTION DROPDOWN -->

                                        <div class="dropdown d-inline-block">


                                            <button class="btn btn-light" data-bs-toggle="dropdown">

                                                <i class="fa-solid fa-ellipsis"></i>

                                            </button>

                                            <ul class="dropdown-menu">

                                                <li>

                                                    <a class="dropdown-item"
                                                        href="{{ route('editParty', $parties->id) }}">

                                                        <i class="fa-solid fa-pen me-2"></i>

                                                        Edit

                                                    </a>

                                                </li>

                                                <li>

                                                    <a class="dropdown-item text-danger" href="{{ route('ShowdeleteParty', $parties->id) }}">

                                                        <i class="fa-solid fa-trash me-2"></i>

                                                        Delete

                                                    </a>

                                                </li>

                                            </ul>

                                        </div>

                                    </td>

                                </tr>
                            @endforeach
                        @endif
                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
