<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DebitNote extends Model
{
    protected $fillable = ['legal_entity_id', 'supplier_bill_id', 'debit_note_number', 'amount', 'status'];
}
