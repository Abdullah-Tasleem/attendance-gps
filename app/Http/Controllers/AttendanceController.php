<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\GpsLog;
use App\Services\AttendanceService;
use App\Services\GpsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService,
        private GpsService $gpsService
    ) {}

    public function dashboard()
    {
        $user       = auth()->user();
        $today      = $user->todayAttendance;
        $history    = Attendance::where('user_id', $user->id)
            ->latest('date')->limit(30)->get();
        $isClockedIn = $this->attendanceService->isClockedIn($user->id);

        return view('employee.dashboard', compact('today', 'history', 'isClockedIn'));
    }

    public function clockIn(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = auth()->user();
        $lat  = $request->latitude;
        $lng  = $request->longitude;

        // Geofence check
        $geoCheck = $this->gpsService->isWithinAllowedLocation($user, $lat, $lng);
        if (!$geoCheck['allowed']) {
            return response()->json(['success' => false, 'message' => $geoCheck['message']], 422);
        }

        $result = $this->attendanceService->clockIn($user, $lat, $lng, $geoCheck['location']->id);

        if ($result['success'] && $user->gps_tracking_enabled) {
            $this->gpsService->logPosition($user->id, $result['attendance']->id, $lat, $lng);
        }

        return response()->json($result);
    }

    public function clockOut(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user   = auth()->user();
        $result = $this->attendanceService->clockOut($user, $request->latitude, $request->longitude);

        return response()->json($result);
    }

    public function logGps(Request $request)
    {
        $request->validate([
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
            'accuracy'     => 'nullable|numeric',
            'attendance_id' => 'required|exists:attendances,id',
        ]);

        $user = auth()->user();
        if (!$user->gps_tracking_enabled) {
            return response()->json(['success' => false], 403);
        }

        $this->gpsService->logPosition(
            $user->id,
            $request->attendance_id,
            $request->latitude,
            $request->longitude,
            $request->accuracy
        );

        return response()->json(['success' => true]);
    }

    public function history()
    {
        $attendances = Attendance::where('user_id', auth()->id())
            ->latest('date')
            ->paginate(30);

        return view('employee.history', compact('attendances'));
    }

    public function correctionRequest(Request $request, Attendance $attendance)
    {
        Gate::authorize('view', $attendance); // policy check

        $request->validate([
            'requested_clock_in'  => 'required|date',
            'requested_clock_out' => 'required|date|after:requested_clock_in',
            'reason'              => 'required|string|max:500',
        ]);

        $attendance->correction()->create([
            'user_id'             => auth()->id(),
            'requested_clock_in'  => $request->requested_clock_in,
            'requested_clock_out' => $request->requested_clock_out,
            'reason'              => $request->reason,
        ]);

        return back()->with('success', 'Correction request submitted.');
    }
}