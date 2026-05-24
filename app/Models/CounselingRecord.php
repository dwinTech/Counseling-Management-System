<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounselingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'appointment_id',
        'session_date',
        'session_number',
        'concern_type',
        'presenting_problem',
        'intervention',
        'recommendations',
        'next_session',
        'counselor_name',
        'is_confidential',
    ];

    protected $casts = [
        'session_date'   => 'date',
        'next_session'   => 'date',
        'is_confidential'=> 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
