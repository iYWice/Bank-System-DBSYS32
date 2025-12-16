<?php

namespace App\Models;

use Illuminate\Container\Attributes\Tag;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Loan extends Model
{
    protected $connection = 'oracle';
    protected $table = 'loans';
    protected $primaryKey = 'loan_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $keyType = 'int';

    protected $fillable = [
        'customer_id',
        'principal',
        'interest_rate',
        'remaining_balance',
        'status'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'loan_id', 'loan_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }
}
