<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['user_id', 'event_id', 'status', 'enrolled_at'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
