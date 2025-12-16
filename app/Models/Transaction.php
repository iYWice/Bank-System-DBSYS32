<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $connection = 'oracle';
    protected $table = 'transactions';
    protected $primaryKey = 'transaction_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $keyType = 'int';

    protected $fillable = [
        'customer_id',
        'loan_id',
        'type',
        'amount'
    ];

    // 👉 CUSTOMER RELATION
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    // 👉 LOAN RELATION
    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }
}
