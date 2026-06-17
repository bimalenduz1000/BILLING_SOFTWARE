<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;


use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index(){
        return view("Dashboard");
    }

    public function deleteBill($table , $id){
        $param = array('is_delete' => 1);
        DB::table($table)->where('id',$id)->update($param);
        return redirect() -> back() -> with('deleted','Bill Deleted Successfully');
    }
}
