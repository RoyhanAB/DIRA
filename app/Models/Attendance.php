<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'work_location_id',
    'shift_id',
    'attendance_date',
    'check_in_time',
    'check_in_latitude',
    'check_in_longitude',
    'check_in_distance',
    'check_in_photo',
    'check_out_time',
    'check_out_latitude',
    'check_out_longitude',
    'check_out_distance',
    'check_out_photo',
    'total_work_minutes',
    'status',
    'location_status',
    'admin_note',
])]
class Attendance extends Model
{
    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'check_in_time' => 'datetime:H:i',
            'check_out_time' => 'datetime:H:i',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workLocation()
    {
        return $this->belongsTo(WorkLocation::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
