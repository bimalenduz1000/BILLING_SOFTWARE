<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Party;
use Illuminate\Support\Facades\Validator;

class PartyController extends Controller
{
    public function addParty(){
        return view('party.addParty');
    }


    // public function manageParty(){
    //     return view('party.manage_party');
    // }


    //Function to Record Data In Database
    public function createParty(Request $request){
        //Validation
        $request -> validate([
            'party_type' => 'required',
            'full_name' => 'required|string|min:5',
            'phone_no' => 'required|numeric|min:10',
            'address' => 'required|string|min:5',
            'account_holder_name' => 'required|string|min:5',
            'account_no' => 'required|numeric|min:10',
            'bank_name' => 'required',
            'ifsc_code' => 'required',
            'zip_code' => 'required',
            'state' => 'required',
            'branch' => 'required'
        ]);

        //Getting All Form Data using Request Object
        $parameter =$request -> all();

        //Remove Token From Post Data Before Inserting
        unset($parameter['_token']);
        Party::create($parameter);

        //Redirect to Add Party Page
        return redirect()->route('add-party')->withStatus("Party Created Successfully");

    }
    //Function to Fetch All Party Records
    public function manageParty(){
        $parties = Party::all();
        return view('party.manage_party',compact('parties'));
    }

    public function editParty($party_id){
        $edit_parties = Party::find($party_id);
        return view('party.editParty',compact('edit_parties'));
    }

    public function editPostParty($id , Request $requ){
        //Validation
        $requ -> validate([
            'party_type' => 'required',
            'full_name' => 'required|string',
            'phone_no' => 'required|numeric',
            'address' => 'required|string|min:5',
            'account_holder_name' => 'required|string|min:5',
            'account_no' => 'required|numeric|min:10',
            'ifsc_code' => 'required',
        ]);
        $parameter = $requ -> all();
        unset($parameter['_token']);
        unset($parameter['_method']);
        Party::where('id',$id)->update($parameter);

        //Redirect to Add Party Page
        return redirect()->route('manageParty')->withStatus("Party Updated Successfully");

    }

    public function ShowdeleteParty($id){
        $party = Party::find($id);
        return view('party.ShowdeleteParty',compact('party'));
    }

    public function deleteParty($id){
        Party::where('id',$id)->delete();
        return redirect()->route('manageParty')
           ->with('deleted', 'Party Deleted Successfully');
    }
}
