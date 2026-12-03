<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Promotions;
use App\Helpers\PromotionHelper;
use App\Http\Resources\PromotionResource;

class PromotionController extends Controller
{
    public function getPromotion()
    {
        $promotions = Promotions::where('isshow', 'Y')
            ->with('image')
            ->orderBy('created_at', 'DESC')
            ->get();

        return response()->json(['data' => PromotionResource::collection($promotions)], 200);
    }

    public function getPromotionWebDefault()
    {
        $promotion = Promotions::where('isdefault', 'Y')
            ->where(function ($query) {
                $query->where('isactive', 'Y')->orWhere('isshow', 'Y');
            })
            ->with('image')
            ->orderBy('created_at', 'DESC')
            ->first();

        if (!$promotion) {
            return response()->json(['data' => false], 200);
        }

        return response()->json(['data' => new PromotionResource($promotion)], 200);
    }

    public function getPromotionByCode($promocode)
    {
        $promotion = Promotions::where('code', $promocode)
            ->where(function ($query) {
                $query->where('isactive', 'Y')->orWhere('isdefault', 'Y');
            })
            ->first();

        if (isset($promotion)) {
            return response()->json(['data' => new PromotionResource($promotion)], 200);
        }

        return response()->json(['data' => false], 200);
    }

    public function promotionCode(Request $request)
    {
        $promo = Promotions::where('code', $request->promo_code)
            ->where(function ($query) {
                $query->where('isactive', 'Y')->orWhere('isdefault', 'Y');
            })
            ->whereColumn('times_used', '<', 'times_use_max')
            ->first();

        if (!isset($promo)) {
            return response()->json(['result' => false, 'data' => 'No promotion code or promotion code ran out.'], 200);
        }

        $depart_date = null;
        if ($request->trip_type == 'one-way' || $request->trip_type == 'multi-trip') {
            $depart_date = $request->depart_date;
        } elseif ($request->trip_type == 'round-trip') {
            $ex = explode(' - ', (string) $request->depart_date);
            $depart_date = $ex[0] ?? null;
        }

        $_trip_type = PromotionHelper::promoTripType($promo->trip_type, $request->trip_type);
        $_depart_date = PromotionHelper::promoDepartDate($promo, $depart_date);
        $_booking_date = PromotionHelper::promoBookingDate($promo);
        $conditions = PromotionHelper::getPromoLines($promo->id);
        $_station = PromotionHelper::stationsMatchConditions(
            $conditions,
            $request->station_from_id,
            $request->station_to_id,
            $request->route_id
        );

        if ($_trip_type && $_depart_date && $_booking_date && $_station) {
            return response()->json([
                'result' => true,
                'data' => $promo,
                'promo_line' => $conditions,
            ], 200);
        }

        $reason = 'Promotion code does not match conditions.';
        if (!$_trip_type) {
            $reason = 'Promotion code does not match trip type.';
        } elseif (!$_depart_date) {
            $reason = 'Promotion code is outside depart date range.';
        } elseif (!$_booking_date) {
            $reason = 'Promotion code is outside booking date range.';
        } elseif (!$_station) {
            $reason = 'Promotion code does not match station/route conditions.';
        }

        return response()->json(['result' => false, 'data' => $reason], 200);
    }

    public function promotionCodeV2($promo_code, $departdate, $trip_type)
    {
        $promo = Promotions::where('code', $promo_code)
            ->where(function ($query) {
                $query->where('isactive', 'Y')->orWhere('isdefault', 'Y');
            })
            ->whereColumn('times_used', '<', 'times_use_max')
            ->first();

        if (!$promo) {
            return response()->json(['result' => false, 'data' => 'No promotion code or promotion code ran out.'], 200);
        }

        $ex = explode('-', $departdate);
        if (count($ex) >= 3) {
            $departdate = $ex[2] . '/' . $ex[1] . '/' . $ex[0];
        }

        $depart_date = null;
        if ($trip_type == 'one-way' || $trip_type == 'multi-trip') {
            $depart_date = $departdate;
        } elseif ($trip_type == 'round-trip') {
            $parts = explode(' - ', $departdate);
            $depart_date = $parts[0] ?? null;
        }

        $_trip_type = PromotionHelper::promoTripType($promo->trip_type, $trip_type);
        $_depart_date = PromotionHelper::promoDepartDate($promo, $depart_date);
        $_booking_date = PromotionHelper::promoBookingDate($promo);
        $conditions = PromotionHelper::getPromoLines($promo->id);

        if ($_trip_type && $_depart_date && $_booking_date) {
            return response()->json([
                'result' => true,
                'data' => $promo,
                'promo_line' => $conditions,
            ], 200);
        }

        return response()->json(['result' => false, 'data' => 'No promotion code or promotion code ran out.'], 200);
    }
}
