<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'user_id', 'date', 'clock_in', 'clock_out',
        'clock_in_lat', 'clock_in_lng', 'clock_out_lat', 'clock_out_lng',
        'clock_in_distance', 'status', 'working_minutes', 'clock_in_location_name',
    ];

    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function correction()
    {
        return $this->hasOne(AttendanceCorrection::class);
    }

    public function gpsLogs()
    {
        return $this->hasMany(GpsLog::class);
    }

    public function getWorkingHoursAttribute(): string
    {
        if (!$this->working_minutes) return '—';
        $h = intdiv($this->working_minutes, 60);
        $m = $this->working_minutes % 60;
        return "{$h}h {$m}m";
    }
}