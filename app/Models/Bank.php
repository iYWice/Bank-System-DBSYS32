<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $connection = 'oracle';
    protected $table = 'banks';
    protected $primaryKey = 'bank_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'balance',
        'total_loans',
        'total_interest'
    ];
}
