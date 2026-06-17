<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Party;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return "This is Vendor Invoice Page";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('VendorBill.vendorBill');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->except('_token');
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('vendor')->insert($data);

        return back()->with('success', 'Vendor added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        echo "Test";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
