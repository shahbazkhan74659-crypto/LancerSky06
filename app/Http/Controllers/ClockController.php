<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

/**
 * The server's time, for the clock on Home. The app itself runs on UTC; the browser is told
 * which time zone to show it in.
 */
class ClockController extends Controller
{
    private const TIMEZONE = 'Asia/Kolkata';

    public function __invoke(): JsonResponse
    {
        return response()->json([
            'now' => now()->getTimestampMs(),
            'timezone' => self::TIMEZONE,
            'label' => 'IST (UTC+05:30)',
        ])->header('Cache-Control', 'no-store');
    }
}
