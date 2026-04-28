<?php
// app/Services/GpsService.php
namespace App\Services;

use App\Models\GpsLog;
use App\Models\Location;
use App\Models\User;

class GpsService
{
    /**
     * Haversine formula — distance in meters between two lat/lng points
     */
    public function distanceInMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R = 6371000; // Earth radius in meters
        $φ1 = deg2rad($lat1);
        $φ2 = deg2rad($lat2);
        $Δφ = deg2rad($lat2 - $lat1);
        $Δλ = deg2rad($lng2 - $lng1);

        $a = sin($Δφ/2)**2 + cos($φ1) * cos($φ2) * sin($Δλ/2)**2;
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return round($R * $c, 2);
    }

    /**
     * Check if the given coordinates fall within ANY of the user's assigned locations
     */
    public function isWithinAllowedLocation(User $user, float $lat, float $lng): array
    {
        $locations = $user->locations()->where('is_active', true)->get();

        if ($locations->isEmpty()) {
            return ['allowed' => false, 'message' => 'No clock-in location assigned to your profile.'];
        }

        foreach ($locations as $location) {
            $distance = $this->distanceInMeters($lat, $lng, $location->latitude, $location->longitude);
            if ($distance <= $location->radius_meters) {
                return [
                    'allowed'      => true,
                    'distance'     => $distance,
                    'location'     => $location,
                    'message'      => "Within {$location->name} ({$distance}m)",
                ];
            }
        }

        return [
            'allowed' => false,
            'message' => 'You are outside all allowed clock-in locations.',
        ];
    }

    /**
     * Log GPS position for tracked employee
     */
    public function logPosition(int $userId, int $attendanceId, float $lat, float $lng, ?float $accuracy = null): GpsLog
    {
        return GpsLog::create([
            'user_id'     => $userId,
            'attendance_id' => $attendanceId,
            'latitude'    => $lat,
            'longitude'   => $lng,
            'accuracy'    => $accuracy,
        ]);
    }
}