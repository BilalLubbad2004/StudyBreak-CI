<?php

use App\BreakPlanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request, BreakPlanner $planner) {
    $minutes = filter_var($request->query('minutes', 25), FILTER_VALIDATE_INT);

    if ($minutes === false || $minutes < 1 || $minutes > 240) {
        return response()->json(['error' => 'Use a whole number from 1 to 240.'], 422);
    }

    return response()->json(['study' => $minutes, 'break' => $planner->minutes($minutes)]);
})->withoutMiddleware('web');
