<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['bank_name', 'account_number', 'account_holder_name'])]
class BankAccount extends Model
{
    //
}
