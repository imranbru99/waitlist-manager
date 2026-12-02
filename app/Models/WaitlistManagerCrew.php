<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitlistManagerCrew extends Model
{
    protected $table = 'b0112_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'station_name', 'skill_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
