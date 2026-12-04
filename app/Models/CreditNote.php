<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditNote extends Model
{
    protected $fillable = ['legal_entity_id', 'sales_invoice_id', 'credit_note_number', 'amount', 'status'];
}
