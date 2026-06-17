<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Invoice</title>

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

        .invoice-card {

            background: white;

            padding: 30px;

            border-radius: 5px;

            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);

        }

        .page-title {

            font-size: 38px;

            font-weight: 700;

            color: #2f3e4d;

            margin-bottom: 20px;

        }

        .section-title {

            font-size: 16px;

            font-weight: 600;

            color: #333;

            margin-bottom: 30px;

            display: flex;

            align-items: center;

            gap: 10px;

        }

        .section-divider {

            border-top: 1px solid #ececec;

            margin: 25px 0;

        }

        .custom-input {

            border: none !important;

            border-bottom: 1px solid #ddd !important;

            border-radius: 0 !important;

            background: transparent !important;

            box-shadow: none !important;

            padding-left: 0;

        }

        .custom-input:focus {

            border-color: #20c997 !important;

        }

        label {

            font-size: 14px;

            color: #666;

            margin-bottom: 8px;

        }

        .summary-box {

            text-align: right;

            line-height: 35px;

            font-size: 20px;

            font-weight: 600;

            color: #555;

            margin-top: 20px;

        }

        .submit-btn {

            background: #19d3a2;

            color: white;

            border: none;

            padding: 12px 35px;

            border-radius: 4px;

            font-weight: 600;

        }

        .submit-btn:hover {

            background: #11b78a;

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        table th {

            border: 1px solid #ddd;

            padding: 12px;

            background: #fafafa;

            text-align: left;

        }

        table td {

            border: 1px solid #ddd;

            padding: 12px;

        }
    </style>

</head>

<body>
    <form method="POST" action="{{ route('vendor-invoice.store')}}">
        @csrf

        <div class="page-title">

            CREATE INVOICE

        </div>

        <div class="invoice-card">

            <!-- DATE -->

            <div class="col-md-2 mb-2 ms-auto">

                Date :
                <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}" class="form-control custom-input">

            </div>

            <!-- ENTER DETAILS -->

            <div class="section-title">

                <i class="fa-solid fa-pen"></i>

                Enter Your Details

            </div>

            <div class="section-divider"></div>

            <div class="row">

                <div class="col-md-4 mb-4">

                    <label>
                        Name
                    </label>

                    <input type="text" name="full_name" class="form-control custom-input" placeholder="Enter Name">

                </div>

                <div class="col-md-4 mb-4">

                    <label>
                        Phone No.
                    </label>

                    <input type="text" name="phone_no" class="form-control custom-input"
                        placeholder="Phone/Mobile no.">

                </div>

                <div class="col-md-4 mb-4">

                    <label>
                        Email
                    </label>

                    <input type="email" name="email" class="form-control custom-input" placeholder="Email Address">

                </div>

            </div>

            <div class="row">

                <div class="col-md-12 mb-4">

                    <label>
                        Address
                    </label>
                    <input type="text" name="address" class="form-control custom-input"
                        placeholder="Destination/Address">

                </div>

            </div>

            <!-- BANK DETAILS -->

            <div class="section-title mt-4">

                <i class="fa-solid fa-pen"></i>

                ENTER YOUR BANK DETAIL

            </div>

            <div class="section-divider"></div>

            <div class="row">

                <div class="col-md-4 mb-4">

                    <label>
                        Account Holder Name
                    </label>

                    <input type="text" name="account_holder_name" class="form-control custom-input"
                        placeholder="Enter Account Holder Name">

                </div>

                <div class="col-md-4 mb-4">

                    <label>
                        Account Number
                    </label>

                    <input type="text" name="account_no" class="form-control custom-input"
                        placeholder="Enter Account Number">

                </div>

                <div class="col-md-4 mb-4">

                    <label>
                        Bank Name
                    </label>

                    <input type="text" name="bank_name" class="form-control custom-input"
                        placeholder="Enter Bank Name">

                </div>

            </div>

            <div class="row">

                <div class="col-md-3 mb-4">

                    <label>
                        IFSC Code
                    </label>

                    <input type="text" name="ifsc_code" class="form-control custom-input" placeholder="IFSC Code">
                </div>

                <div class="col-md-9 mb-4">

                    <label>
                        Bank Address
                    </label>

                    <input type="text" name="branch_address" class="form-control custom-input"
                        placeholder="Destination/Address">

                </div>

            </div>

            <!-- PRODUCT DETAILS -->

            <div class="section-title mt-4">

                <i class="fa-solid fa-pen"></i>

                ENTER PRODUCT/ITEM DETAIL

            </div>

            <div class="section-divider"></div>

            <table>

                <thead>

                    <tr>

                        <th>
                            DESCRIPTIONS
                        </th>

                        <th>
                            TOTAL AMOUNT
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>

                            <textarea class="form-control" rows="2"></textarea>

                        </td>

                        <td>

                            <input type="number" id="amount" class="form-control" placeholder="Enter Amount">

                        </td>

                    </tr>

                </tbody>

            </table>

            <!-- SUMMARY -->

            <!-- BUTTON -->

            <div class="text-end mt-4">

                <button type="submit" class="submit-btn">

                    SUBMIT
                    <i class="fa-solid fa-arrow-right ms-2"></i>

                </button>

            </div>

        </div>

    </form>
</body>

</html>
