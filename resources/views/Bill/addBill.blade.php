@extends('layout.app')
@section('content')
    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->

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

        .section-title {

            font-size: 28px;

            font-weight: 700;

            margin-bottom: 30px;

            color: #333;

        }

        .sub-title {

            font-size: 20px;

            font-weight: 600;

            margin-bottom: 25px;

            color: #444;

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

            border-color: #3b82f6 !important;

        }

        label {

            font-size: 14px;

            color: #666;

            margin-bottom: 8px;

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        table th {

            border: 1px solid #ddd;

            padding: 12px;

            background: #fafafa;

            text-align: center;

        }

        table td {

            border: 1px solid #ddd;

            padding: 12px;

        }

        .summary-box {

            text-align: right;

            line-height: 35px;

            font-size: 18px;

            font-weight: 600;

            color: #444;

        }

        .submit-btn {

            background: #4f6df5;

            color: white;

            border: none;

            padding: 12px 25px;

            border-radius: 4px;

        }

        .submit-btn:hover {

            background: #3555ea;

        }

        .gst-value {

            font-size: 14px;

            color: #4f6df5;

            margin-top: 8px;

            font-weight: 600;

        }
    </style>

    <div class="container-fluid">

        <div class="section-title">
            CREATE GST BILL
        </div>

        <div class="invoice-card">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Validation Errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('CreateGSTBill') }}">

                @csrf

                <!-- INVOICE BASIC INFO -->

                <div class="sub-title">
                    INVOICE BASIC INFO
                </div>

                <div class="row">

                    <!-- CLIENT TYPE -->

                    <div class="col-md-4 mb-4">

                        <label>Party</label>

                        <select name="party_id" class="form-select custom-input">

                            <option value="" selected>
                                Select Party
                            </option>
                            @foreach ($parties as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->full_name }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <!-- INVOICE DATE -->

                    <div class="col-md-4 mb-4">

                        <label>Invoice Date</label>

                        <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}"
                            class="form-control custom-input">

                    </div>

                    <!-- INVOICE NUMBER -->

                    <div class="col-md-4 mb-4">

                        <label>Invoice Number</label>

                        <input type="text" name="invoice_no" value="{{ $invoiceNo }}" readonly
                            class="form-control custom-input">

                    </div>

                </div>

                <!-- ITEM DETAILS -->

                <div class="sub-title mt-4">
                    ITEM DETAILS
                </div>

                <table class="table">

                    <thead>

                        <tr>

                            <th>DESCRIPTIONS</th>

                            <th>TOTAL AMOUNT</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <!-- DESCRIPTION -->

                            <td>

                                <textarea name="item_description" class="form-control" rows="3" placeholder="Enter Item Description"></textarea>

                            </td>

                            <!-- AMOUNT -->

                            <td>

                                <input type="number" id="amount" name="bill_amount" class="form-control" placeholder="Enter Amount">

                            </td>

                        </tr>

                    </tbody>

                </table>

                <!-- GST SECTION -->

                <div class="row mt-5">

                    <!-- CGST -->

                    <div class="col-md-3 mb-4">

                        <label>CGST (%)</label>

                        <input type="number" name="cgst_rate" id="cgst" class="form-control custom-input"
                            placeholder="CGST Rate">

                        <div class="gst-value">

                            CGST Amount:
                            ₹<span id="cgstAmount">0</span>

                        </div>

                        <!-- Hidden Input -->

                        <input type="hidden" name="cgst_amount" id="cgstAmountInput">

                    </div>

                    <!-- SGST -->

                    <div class="col-md-3 mb-4">

                        <label>SGST (%)</label>

                        <input type="number" name="sgst_rate" id="sgst" class="form-control custom-input"
                            placeholder="SGST Rate">

                        <div class="gst-value">

                            SGST Amount:
                            ₹<span id="sgstAmount">0</span>

                        </div>

                        <!-- Hidden Input -->

                        <input type="hidden" name="sgst_amount" id="sgstAmountInput">

                    </div>

                    <!-- IGST -->

                    <div class="col-md-3 mb-4">

                        <label>IGST (%)</label>

                        <input type="number" name="igst_rate" id="igst" class="form-control custom-input"
                            placeholder="IGST Rate">

                        <div class="gst-value">

                            IGST Amount:
                            ₹<span id="igstAmount">0</span>

                        </div>

                        <!-- Hidden Input -->

                        <input type="hidden" name="igst_amount" id="igstAmountInput">

                    </div>

                    <!-- SUMMARY -->

                    <div class="col-md-3">

                        <div class="summary-box">

                            <div>
                                Total Amount:
                                ₹<span id="totalAmount">0</span>
                            </div>

                            <div>
                                Tax:
                                ₹<span id="taxAmount">0</span>
                            </div>

                            <div>
                                Net Amount:
                                ₹<span id="netAmount">0</span>
                            </div>

                        </div>

                        <!-- Hidden Inputs -->

                        <input type="hidden" name="tax_amount" id="taxAmountInput">

                        <input type="hidden" name="net_amount" id="netAmountInput">

                    </div>

                </div>

                <!-- DECLARATION -->

                <div class="mt-4">

                    <label>Declaration</label>

                    <textarea name="declaration" class="form-control" rows="4" placeholder="Enter Declaration"></textarea>

                </div>

                <!-- SUBMIT BUTTON -->

                <div class="text-end mt-4">

                    <button type="submit" class="submit-btn">

                        SUBMIT

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- GST CALCULATION -->

    <script>
        const amountInput = document.getElementById("amount");

        const cgstInput = document.getElementById("cgst");

        const sgstInput = document.getElementById("sgst");

        const igstInput = document.getElementById("igst");

        const totalAmount = document.getElementById("totalAmount");

        const taxAmount = document.getElementById("taxAmount");

        const netAmount = document.getElementById("netAmount");

        const cgstAmount = document.getElementById("cgstAmount");

        const sgstAmount = document.getElementById("sgstAmount");

        const igstAmount = document.getElementById("igstAmount");

        function calculateGST() {

            let amount = parseFloat(amountInput.value) || 0;

            let cgst = parseFloat(cgstInput.value) || 0;

            let sgst = parseFloat(sgstInput.value) || 0;

            let igst = parseFloat(igstInput.value) || 0;

            let cgstValue = (amount * cgst) / 100;

            let sgstValue = (amount * sgst) / 100;

            let igstValue = (amount * igst) / 100;

            let totalTax = cgstValue + sgstValue + igstValue;

            let finalAmount = amount + totalTax;

            cgstAmount.innerText = cgstValue.toFixed(2);

            sgstAmount.innerText = sgstValue.toFixed(2);

            igstAmount.innerText = igstValue.toFixed(2);

            totalAmount.innerText = amount.toFixed(2);

            taxAmount.innerText = totalTax.toFixed(2);

            netAmount.innerText = finalAmount.toFixed(2);

            document.getElementById("cgstAmountInput").value = cgstValue.toFixed(2);

            document.getElementById("sgstAmountInput").value = sgstValue.toFixed(2);

            document.getElementById("igstAmountInput").value = igstValue.toFixed(2);

            document.getElementById("taxAmountInput").value = totalTax.toFixed(2);

            document.getElementById("netAmountInput").value = finalAmount.toFixed(2);
        }

        amountInput.addEventListener("input", calculateGST);

        cgstInput.addEventListener("input", calculateGST);

        sgstInput.addEventListener("input", calculateGST);

        igstInput.addEventListener("input", calculateGST);
    </script>

    </body>

    </html>
@endsection
