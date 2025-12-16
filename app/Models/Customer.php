<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $connection = 'oracle';
    protected $table = 'customers';
    protected $primaryKey = 'customer_id';

    // Oracle uses sequence + trigger
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'first_name',
        'last_name',
        'balance'
    ];

    /* Relationships */

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'customer_id', 'customer_id');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class, 'customer_id', 'customer_id');
    }
}
