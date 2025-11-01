<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CarBookingController extends Controller
{
    public function getAvailableCars(Request $request)
    {
        $validated = $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date|after:start',
            'model' => 'sometimes|string',
            'category' => 'sometimes|integer',
        ]);

        $user = DB::table('users')->select('id', 'position_id')->first();

        if (!$user || !$user->position_id) {
            return response()->json([
                'count' => 0,
                'items' => [],
                'note' => 'Нет текущего пользователя или у пользователя не указана должность (position_id).'
            ], 400);
        }

        $allowedCategoryIds = DB::table('position_allowed_categories')
            ->where('position_id', $user->position_id)
            ->pluck('category_id');

        if ($allowedCategoryIds->isEmpty()) {
            return response()->json(['count' => 0, 'items' => []]);
        }

        $start = $validated['start'];
        $end   = $validated['end'];

        $cars = DB::table('cars as c')
            ->join('car_models as m', 'm.id', '=', 'c.model_id')
            ->join('comfort_categories as cc', 'cc.id', '=', 'm.comfort_category_id')
            ->join('drivers as d', 'd.id', '=', 'c.driver_id')
            ->where('c.is_active', true)
            ->whereIn('cc.id', $allowedCategoryIds)
            ->when(isset($validated['model']), fn($q) =>
            $q->where('m.model', 'like', '%' . $validated['model'] . '%'))
            ->when(isset($validated['category']), fn($q) =>
            $q->where('cc.id', $validated['category']))
            ->whereNotExists(function ($sub) use ($start, $end) {
                $sub->select(DB::raw(1))
                    ->from('car_bookings as b')
                    ->whereColumn('b.car_id', 'c.id')
                    ->whereIn('b.status', ['pending', 'approved'])
                    ->where(function ($w) use ($start, $end) {
                        $w->where('b.end_at', '>', $start)
                            ->where('b.start_at', '<', $end);
                    });
            })
            ->select([
                'c.id',
                'm.brand',
                'm.model',
                'cc.id as category_id',
                'cc.name as category_name',
                'c.plate_number',
                'd.full_name as driver_name',
                'd.phone as driver_phone',
            ])
            ->orderBy('cc.rank')
            ->orderBy('m.brand')
            ->orderBy('m.model')
            ->get();

        return response()->json([
            'count' => $cars->count(),
            'items' => $cars,
        ]);
    }
}
