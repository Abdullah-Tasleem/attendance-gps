<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'name', 'email', 'password',
        'employee_id', 'phone', 'department', 'designation',
        'is_active', 'gps_tracking_enabled', 'manager_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'employee_locations');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function gpsLogs()
    {
        return $this->hasMany(GpsLog::class);
    }

    public function todayAttendance()
    {
        return $this->hasOne(Attendance::class)->whereDate('date', today());
    }
}