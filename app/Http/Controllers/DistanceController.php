<?php

namespace App\Http\Controllers;

use App\Services\GoogleMapService;
use Illuminate\Http\Request;

class DistanceController extends Controller
{
    protected $googleMapService;

    public function __construct(GoogleMapService $googleMapService)
    {
        $this->googleMapService = $googleMapService;
    }

    public function distance(Request $request)
    {
        $origin = $request->input('origin');
        $destination = $request->input('destination');

        $distance = $this->googleMapService->getDistance($origin, $destination);

        return response()->json(['distance' => $distance]);
    }
}
