<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = ['token', 'starts_at', 'ends_at', 'timezone', 'name', 'email', 'company', 'country', 'phone', 'service', 'topic', 'status'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    /** Start time formatted in a given time zone, e.g. "Tue 18 Nov 2026, 2:30 pm". */
    public function startIn(string $tz): string
    {
        return $this->starts_at->copy()->setTimezone($tz)->format('D j M Y, g:i a');
    }
}
