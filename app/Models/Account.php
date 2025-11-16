<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'account_number',
        'personal_code',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];
}
