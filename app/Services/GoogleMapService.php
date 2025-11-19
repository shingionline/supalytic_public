<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleMapService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GOOGLE_API_KEY');
    }

    public function getDistance($origin, $destination)
    {
        $response = Http::get('https://maps.googleapis.com/maps/api/distancematrix/json', [
            'origins' => $origin,
            'destinations' => $destination,
            'key' => $this->apiKey,
            'units' => 'metric',
        ]);

        $data = $response->json();

        if (!empty($data['rows'][0]['elements'][0]['distance']['value'])) {
            // Convert meters to kilometers
            return $data['rows'][0]['elements'][0]['distance']['value'] / 1000;
        }

        return null;
    }
}
