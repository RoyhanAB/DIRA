<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'start_time', 'end_time', 'late_tolerance_minutes', 'checkout_tolerance_minutes', 'is_active'])]
class Shift extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
        ];
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
