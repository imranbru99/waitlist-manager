<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitlistManagerDiary extends Model
{
    protected $table = 'b0112_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'entry_body', 'severity', 'attachment_ref'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
