<?php
// app/Services/AttendanceService.php
namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class AttendanceService
{
    // Office rules
    const WORK_START      = '09:30';
    const WORK_END        = '18:30';
    const GRACE_MINUTES   = 15;        // allowed without mark
    const LATE_WINDOW_MIN = 30;        // late mark allowed up to 30 min after grace
    const MAX_LATE_MARKS  = 3;         // after 3 lates in a month → half day

    public function determineStatus(Carbon $clockIn, int $lateCountThisMonth): string
    {
        $workStart = Carbon::parse($clockIn->format('Y-m-d') . ' ' . self::WORK_START);
        $graceCutoff = $workStart->copy()->addMinutes(self::GRACE_MINUTES);
        $lateCutoff  = $workStart->copy()->addMinutes(self::GRACE_MINUTES + self::LATE_WINDOW_MIN);

        if ($clockIn->lte($graceCutoff)) {
            return 'present';
        }

        if ($clockIn->lte($lateCutoff)) {
            // late mark — after 3 lates this month it becomes half_day
            return ($lateCountThisMonth >= self::MAX_LATE_MARKS) ? 'half_day' : 'late';
        }

        return 'half_day';
    }

    public function countLateMarksThisMonth(int $userId): int
    {
        return Attendance::where('user_id', $userId)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->where('status', 'late')
            ->count();
    }

    public function clockIn(User $user, float $lat, float $lng, int $locationId): array
    {
        if ($this->hasClockdInToday($user->id)) {
            return ['success' => false, 'message' => 'Already clocked in today.'];
        }

        $lateCount = $this->countLateMarksThisMonth($user->id);
        $now       = now();
        $status    = $this->determineStatus($now, $lateCount);

        $attendance = Attendance::create([
            'user_id'             => $user->id,
            'date'                => today(),
            'clock_in'            => $now,
            'clock_in_lat'        => $lat,
            'clock_in_lng'        => $lng,
            'clock_in_distance'   => null, // set before calling this
            'status'              => $status,
        ]);

        return ['success' => true, 'attendance' => $attendance, 'status' => $status];
    }

    public function clockOut(User $user, float $lat, float $lng): array
    {
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->whereNotNull('clock_in')
            ->whereNull('clock_out')
            ->first();

        if (!$attendance) {
            return ['success' => false, 'message' => 'No active clock-in found.'];
        }

        $now     = now();
        $minutes = $attendance->clock_in->diffInMinutes($now);

        $attendance->update([
            'clock_out'          => $now,
            'clock_out_lat'      => $lat,
            'clock_out_lng'      => $lng,
            'working_minutes'    => $minutes,
        ]);

        return ['success' => true, 'attendance' => $attendance];
    }

    public function hasClockdInToday(int $userId): bool
    {
        return Attendance::where('user_id', $userId)
            ->whereDate('date', today())
            ->whereNotNull('clock_in')
            ->exists();
    }

    public function isClockedIn(int $userId): bool
    {
        return Attendance::where('user_id', $userId)
            ->whereDate('date', today())
            ->whereNotNull('clock_in')
            ->whereNull('clock_out')
            ->exists();
    }
}