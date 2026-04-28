<?php
// app/Http/Controllers/Admin/AttendanceController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('user')
            ->when($request->date, fn($q) => $q->whereDate('date', $request->date))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id));

        // Managers only see their team
        if (auth()->user()->hasRole('manager')) {
            $teamIds = User::where('manager_id', auth()->id())->pluck('id');
            $query->whereIn('user_id', $teamIds);
        }

        $attendances = $query->latest('date')->paginate(30);
        $employees   = User::orderBy('name')->get();

        return view('admin.attendance.index', compact('attendances', 'employees'));
    }

    public function corrections()
    {
        $corrections = AttendanceCorrection::with(['user', 'attendance'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.attendance.corrections', compact('corrections'));
    }

    public function approveCorrection(Request $request, AttendanceCorrection $correction)
    {
        $data = $request->validate([
            'action'     => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $action = $data['action'];

        $correction->update([
            'status'      => $action,
            'reviewed_by' => auth()->id(),
            'admin_note'  => $data['admin_note'] ?? null,
        ]);

        if ($action === 'approved') {
            $correction->attendance->update([
                'clock_in'        => $correction->requested_clock_in,
                'clock_out'       => $correction->requested_clock_out,
                'working_minutes' => $correction->requested_clock_in
                    ->diffInMinutes($correction->requested_clock_out),
            ]);
        }

        return back()->with('success', 'Correction ' . $action . '.');
    }

    public function export(Request $request)
    {
        $attendances = Attendance::with('user')
            ->when($request->from, fn($q) => $q->whereDate('date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('date', '<=', $request->to))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->get();

        $csv = "Employee,Employee ID,Date,Clock In,Clock Out,Working Hours,Status\n";
        foreach ($attendances as $a) {
            $csv .= implode(',', [
                $a->user->name,
                $a->user->employee_id,
                $a->date->format('Y-m-d'),
                $a->clock_in?->format('H:i') ?? '-',
                $a->clock_out?->format('H:i') ?? '-',
                $a->working_hours,
                $a->status,
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}