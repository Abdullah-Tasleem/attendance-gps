<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpsLog extends Model
{
    protected $fillable = ['user_id', 'attendance_id', 'latitude', 'longitude', 'accuracy'];

    public function user() { return $this->belongsTo(User::class); }
    public function attendance() { return $this->belongsTo(Attendance::class); }
}