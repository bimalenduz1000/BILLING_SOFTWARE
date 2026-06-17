<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $table = "parties";

    protected $primaryKey = "id";

    //Fillable is Manditory
    protected $fillable = [

        'party_type',
        'full_name',
        'phone_no',
        'address',
        'account_holder_name',
        'account_no',
        'bank_name',
        'ifsc_code',
        'zip_code',
        'state',
        'branch'

    ];
    public function gstBills()
    { 
        return $this->hasMany(GSTBilling::class, 'party_id');
    }
    use HasFactory;

}
