<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierBill extends Model
{
    protected $fillable = ['legal_entity_id', 'supplier_id', 'bill_number', 'bill_date', 'due_date', 'amount', 'status'];
}
