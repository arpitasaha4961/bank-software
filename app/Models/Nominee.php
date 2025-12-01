<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nominee extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id',
        'nominee_name',
        'relation',
        'nominee_age',
        'phone_number',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }
}
