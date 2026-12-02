<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitlistManagerParty extends Model
{
    protected $table = 'b0112_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'owner_name', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}
