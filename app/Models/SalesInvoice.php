<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesInvoice extends Model
{
    protected $fillable = ['legal_entity_id', 'customer_id', 'invoice_number', 'invoice_date', 'amount', 'status'];
}
