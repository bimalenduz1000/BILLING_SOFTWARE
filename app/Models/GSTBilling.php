<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GSTBilling extends Model
{

    // Table Name
    protected $table = "gst_bills";

    // Primary Key
    protected $primaryKey = "id";

    // Fillable
    protected $fillable = [

        'party_id',

        'invoice_date',

        'invoice_no',

        'item_description',

        'total_amount',

        'cgst_rate',

        'sgst_rate',

        'igst_rate',

        'cgst_amount',

        'sgst_amount',

        'igst_amount',

        'tax_amount',

        'net_amount',

        'declaration'

    ];

    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id');
    }
    use HasFactory;
}
