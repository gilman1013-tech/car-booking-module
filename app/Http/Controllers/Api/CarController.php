<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    public function available(Request $request)
    {
        $validated = $request->validate([
            'start' => 'required|date',
            'end' => 'required|date|after:start',
            'model_id' => 'nullable|integer|exists:car_models,id',
            'category_id' => 'nullable|integer|exists:comfort_categories,id',
        ]);


        $user = DB::table('users')->first();

        $allowedCategoryIds = DB::table('position_allowed_categories')
            ->where('position_id', $user->position_id ?? 1)
            ->pluck('category_id');

        $query = DB::table('cars as c')
            ->join('car_models as m', 'm.id', '=', 'c.model_id')
            ->join('comfort_categories as cc', 'cc.id', '=', 'm.comfort_category_id')
            ->join('drivers as d', 'd.id', '=', 'c.driver_id')
            ->where('c.is_active', true)
            ->whereIn('cc.id', $allowedCategoryIds);

        if ($request->model_id) {
            $query->where('m.id', $request->model_id);
        }
        if ($request->category_id) {
            $query->where('cc.id', $request->category_id);
        }

        $query->whereNotExists(function ($sub) use ($validated) {
            $sub->select(DB::raw(1))
                ->from('car_bookings as b')
                ->whereColumn('b.car_id', 'c.id')
                ->whereIn('b.status', ['pending', 'approved'])
                ->where(function ($s) use ($validated) {
                    $s->whereBetween(DB::raw('?::timestamp'), [DB::raw('b.start_at'), DB::raw('b.end_at')])
                        ->orWhereBetween(DB::raw('?::timestamp'), [DB::raw('b.start_at'), DB::raw('b.end_at')])
                        ->orWhere(function ($q) use ($validated) {
                            $q->where('b.start_at', '<=', $validated['start'])
                                ->where('b.end_at', '>=', $validated['end']);
                        });
                })
                ->addBinding([$validated['start'], $validated['end']], 'select');
        });

        $cars = $query->select([
            'c.id',
            'm.brand',
            'm.model',
            'cc.name as category_name',
            'cc.rank as category_rank',
            'c.plate_number',
            'd.full_name as driver_name',
            'd.phone as driver_phone'
        ])->orderBy('cc.rank')->get();

        return response()->json([
            'count' => $cars->count(),
            'items' => $cars
        ]);
    }
}
