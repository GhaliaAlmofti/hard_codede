<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id', 'title', 'start_at', 'location',
        'capacity', 'enrolled', 'banner', 'status'
    ];


    protected $casts = [
        'start_at' => 'datetime',
    ];
}
