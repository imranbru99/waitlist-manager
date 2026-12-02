<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitlistManagerCash extends Model
{
    protected $table = 'b0112_cash';

    protected $fillable = ['money_title', 'due_on', 'money_state', 'reference_code', 'receipt_sent', 'money_note'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean'];
}
