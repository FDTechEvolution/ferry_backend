<?php

namespace App\Helpers;

use App\Models\PromotionLines;
use App\Models\Promotions;
use App\Models\Route;

class PromotionHelper
{
    public static function promotionCode($promo_code)
    {
        $promo = Promotions::where('code', $promo_code)
            ->whereColumn('times_used', '<', 'times_use_max')
            ->first();

        if (isset($promo)) {
            if ($promo->trip_type == null) {
                return ['result' => true, 'data' => $promo];
            }
        }

        return ['result' => false, 'data' => 'No promotion code or promotion code ran out.'];
    }

    public static function promoTripType($promo_trip, $trip_type)
    {
        if ($promo_trip == null || $promo_trip == 'all') {
            return true;
        }

        return $promo_trip == $trip_type;
    }

    public static function promoDepartDate($promo, $date)
    {
        if ($promo->depart_date_start == null && $promo->depart_date_end == null) {
            return true;
        }

        if ($date == null || $date === '') {
            return false;
        }

        $_date = explode('/', $date);
        if (count($_date) < 3) {
            return false;
        }

        $depart_start = date('Y-m-d', strtotime($_date[2] . '-' . $_date[1] . '-' . $_date[0]));
        $promo_start = date('Y-m-d', strtotime($promo->depart_date_start));
        $promo_end = date('Y-m-d', strtotime($promo->depart_date_end));

        if ($promo->depart_date_start == null) {
            return true;
        }

        return self::dateBetween($depart_start, $promo_start, $promo_end);
    }

    public static function dateBetween($date, $start, $end)
    {
        return ($date >= $start) && ($date <= $end);
    }

    public static function promoBookingDate($promo)
    {
        if ($promo->booking_start_date == null || $promo->booking_end_date == null) {
            return true;
        }

        $booking_date = date('Y-m-d');

        return self::dateBetween($booking_date, $promo->booking_start_date, $promo->booking_end_date);
    }

    /**
     * Active promotion lines grouped by type.
     */
    public static function getPromoLines($promotionId): array
    {
        $promo_lines = PromotionLines::where('promotion_id', $promotionId)
            ->where('isactive', 'Y')
            ->get();

        $inCondition = [
            'route' => [],
            'from' => [],
            'to' => [],
        ];

        foreach ($promo_lines as $line) {
            if ($line->type == 'ROUTE' && $line->route_id) {
                $inCondition['route'][] = $line->route_id;
            }
            if ($line->type == 'STATION_FROM' && $line->station_id) {
                $inCondition['from'][] = $line->station_id;
            }
            if ($line->type == 'STATION_TO' && $line->station_id) {
                $inCondition['to'][] = $line->station_id;
            }
        }

        return $inCondition;
    }

    /**
     * Backward-compatible alias — returns condition arrays for API clients.
     */
    public static function promoStation($promo, $station_from = null, $station_to = null)
    {
        return self::getPromoLines($promo->id);
    }

    /**
     * Does this route satisfy promotion station/route conditions?
     * Empty restriction group = no limit for that group.
     * Non-empty groups are AND-ed together.
     */
    public static function routeMatchesConditions(array $conditions, $routeId, $stationFromId = null, $stationToId = null): bool
    {
        $hasRoute = !empty($conditions['route']);
        $hasFrom = !empty($conditions['from']);
        $hasTo = !empty($conditions['to']);

        if (!$hasRoute && !$hasFrom && !$hasTo) {
            return true;
        }

        if ($hasRoute && !in_array($routeId, $conditions['route'], true) && !in_array((string) $routeId, $conditions['route'], true)) {
            return false;
        }

        if ($hasFrom) {
            if ($stationFromId === null || $stationFromId === '') {
                return false;
            }
            if (!in_array($stationFromId, $conditions['from'], true) && !in_array((string) $stationFromId, $conditions['from'], true)) {
                return false;
            }
        }

        if ($hasTo) {
            if ($stationToId === null || $stationToId === '') {
                return false;
            }
            if (!in_array($stationToId, $conditions['to'], true) && !in_array((string) $stationToId, $conditions['to'], true)) {
                return false;
            }
        }

        return true;
    }

    public static function routeModelMatchesPromo(array $conditions, Route $route): bool
    {
        if (($route->ispromocode ?? 'N') !== 'Y') {
            return false;
        }

        return self::routeMatchesConditions(
            $conditions,
            $route->id,
            $route->station_from_id,
            $route->station_to_id
        );
    }

    /**
     * Station-only check for promotion/check API (no route required).
     */
    public static function stationsMatchConditions(array $conditions, $stationFromId = null, $stationToId = null, $routeId = null): bool
    {
        $hasRoute = !empty($conditions['route']);
        $hasFrom = !empty($conditions['from']);
        $hasTo = !empty($conditions['to']);

        if (!$hasRoute && !$hasFrom && !$hasTo) {
            return true;
        }

        if ($hasFrom) {
            if ($stationFromId === null || $stationFromId === '') {
                return false;
            }
            if (!in_array($stationFromId, $conditions['from'], true) && !in_array((string) $stationFromId, $conditions['from'], true)) {
                return false;
            }
        }

        if ($hasTo) {
            if ($stationToId === null || $stationToId === '') {
                return false;
            }
            if (!in_array($stationToId, $conditions['to'], true) && !in_array((string) $stationToId, $conditions['to'], true)) {
                return false;
            }
        }

        if ($hasRoute && $routeId !== null && $routeId !== '') {
            if (!in_array($routeId, $conditions['route'], true) && !in_array((string) $routeId, $conditions['route'], true)) {
                return false;
            }
        }

        return true;
    }

    public static function promoDiscount($amount, $promo)
    {
        if ($promo->discount_type == 'PERCENT') {
            return $amount - ((intval($promo->discount) / 100) * $amount);
        }

        if ($promo->discount_type == 'THB') {
            return $amount - intval($promo['discount']);
        }

        return $amount;
    }
}
