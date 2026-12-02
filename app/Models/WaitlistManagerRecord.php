<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitlistManagerRecord extends Model
{
    protected $table = 'b0112_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'channel_name', 'handler_name', 'condition_note'];

    protected $casts = [];
}
