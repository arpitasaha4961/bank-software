<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
     protected $fillable = [
        'account_holder',
        'account_number',
        'balance',
    ];

    public function nominees() {
    return $this->hasMany(Nominee::class);
}

}
