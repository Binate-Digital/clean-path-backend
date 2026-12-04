<?php

namespace App\Services;

use App\Models\GeofenceDestination;
use App\Models\User;

class GeofenceService
{
    /**
     * @return array{compliant: bool, nearestDestination: ?array, distanceMeters: ?float, radiusMeters: float}
     */
    public function evaluate(?float $lat, ?float $lng, int $userId, float $radiusMeters = 350): array
    {
        if ($lat === null || $lng === null) {
            return [
                'compliant' => true,
                'nearestDestination' => null,
                'distanceMeters' => null,
                'radiusMeters' => $radiusMeters,
                'note' => 'No coordinates provided — compliance assumed for manual check-in.',
            ];
        }

        $destinations = GeofenceDestination::query()
            ->where('user_id', $userId)
            ->where('is_authorized', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        if ($destinations->isEmpty()) {
            // Also allow "home" soft compliance when no destinations seeded.
            return [
                'compliant' => true,
                'nearestDestination' => null,
                'distanceMeters' => null,
                'radiusMeters' => $radiusMeters,
                'note' => 'No authorized destinations on file.',
            ];
        }

        $nearest = null;
        $nearestDistance = null;
        foreach ($destinations as $dest) {
            $d = $this->haversineMeters($lat, $lng, (float) $dest->latitude, (float) $dest->longitude);
            if ($nearestDistance === null || $d < $nearestDistance) {
                $nearestDistance = $d;
                $nearest = [
                    'id' => $dest->id,
                    'name' => $dest->name,
                    'category' => $dest->category,
                ];
            }
        }

        $user = User::query()->find($userId);
        $phase = (int) ($user?->safety_phase ?: 2);
        // Phase 3 = check-in only, more lenient radius.
        $effectiveRadius = $phase >= 3 ? $radiusMeters * 2 : $radiusMeters;

        return [
            'compliant' => $nearestDistance !== null && $nearestDistance <= $effectiveRadius,
            'nearestDestination' => $nearest,
            'distanceMeters' => $nearestDistance !== null ? round($nearestDistance, 1) : null,
            'radiusMeters' => $effectiveRadius,
            'note' => null,
        ];
    }

    public function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 2 * $earth * asin(min(1, sqrt($a)));
    }
}
