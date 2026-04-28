<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\GpsLog;
use App\Models\User;
use Illuminate\Http\Request;

class GpsController extends Controller
{
    public function index()
    {
        $employees = User::where('gps_tracking_enabled', true)->get();
        return view('admin.gps.index', compact('employees'));
    }

    public function route(Request $request, User $employee)
    {
        $date = $request->date ?? today()->format('Y-m-d');

        $attendance = Attendance::where('user_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        $logs = $attendance
            ? GpsLog::where('attendance_id', $attendance->id)->orderBy('created_at')->get()
            : collect();

        return view('admin.gps.route', compact('employee', 'attendance', 'logs', 'date'));
    }
}