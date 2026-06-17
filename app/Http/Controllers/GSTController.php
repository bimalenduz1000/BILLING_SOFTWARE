<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GSTBilling;
use App\Models\Party;

class GSTController extends Controller
{
    public function addBill()
    {
        $data['parties'] = Party::where('party_type', 'client')
                                ->orderBy('full_name')
                                ->get();

        // Generate Invoice Number
        $lastBill = GSTBilling::orderBy('id', 'desc')->first();

        if ($lastBill) {

            $lastNumber = (int) substr($lastBill->invoice_no, 2);

            $nextNumber = $lastNumber + 1;

        } else {

            $nextNumber = 1;
        }

        $data['invoiceNo'] = "JV" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);

        return view('Bill.addBill', $data);
    }

    public function manageBill()
    {
        $GSTRecord = GSTBilling::with('party') ->where('is_delete',0) -> get();
        return view('Bill.manageBill',compact('GSTRecord'));
    }


    public function CreateGSTBill(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'party_id'         => 'required|integer',
            'invoice_no'       => 'required|string',
            'invoice_date'     => 'required|date',
            'item_description' => 'required|string|min:5',
            'bill_amount'      => 'required|numeric|min:0.01',
            'cgst_rate'        => 'nullable|numeric|min:0',
            'sgst_rate'        => 'nullable|numeric|min:0',
            'igst_rate'        => 'nullable|numeric|min:0',
            'cgst_amount'      => 'nullable|numeric',
            'sgst_amount'      => 'nullable|numeric',
            'igst_amount'      => 'nullable|numeric',
            'tax_amount'       => 'nullable|numeric',
            'net_amount'       => 'nullable|numeric',
            'declaration'      => 'nullable|string',
        ]);

        // Prepare data for insertion
        $data = [
            'party_id'         => $validated['party_id'],
            'invoice_no'       => $validated['invoice_no'],
            'invoice_date'     => $validated['invoice_date'],
            'item_description' => $validated['item_description'],
            'total_amount'     => $validated['bill_amount'],
            'cgst_rate'        => $validated['cgst_rate'] ?? 0,
            'sgst_rate'        => $validated['sgst_rate'] ?? 0,
            'igst_rate'        => $validated['igst_rate'] ?? 0,
            'cgst_amount'      => $validated['cgst_amount'] ?? 0,
            'sgst_amount'      => $validated['sgst_amount'] ?? 0,
            'igst_amount'      => $validated['igst_amount'] ?? 0,
            'tax_amount'       => $validated['tax_amount'] ?? 0,
            'net_amount'       => $validated['net_amount'] ?? 0,
            'declaration'      => $validated['declaration'] ?? '',
        ];

        try {
            GSTBilling::create($data);
            return redirect()
                ->route('manageBill')
                ->with('status', 'GST Bill Created Successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error creating bill: ' . $e->getMessage())
                ->withInput();
        }
    }
}