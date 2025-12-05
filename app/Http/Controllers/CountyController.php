<?php

namespace App\Http\Controllers;

use App\Models\County;
use App\Models\State;
use Illuminate\Http\Request;

class CountyController extends Controller
{
    public function getCountiesByState($stateCode)
    {
        $state = State::where('code', $stateCode)->first();

        if (!$state) {
            return response()->json(['error' => 'State not found'], 404);
        }

        $counties = County::where('state_id', $state->id)
            ->select('id', 'name', 'fips_code')
            ->orderBy('name')
            ->get();

        return response()->json([
            'state' => $state,
            'counties' => $counties,
        ]);
    }

    public function getCountyGeoJSON($stateCode)
    {
        // This will fetch county boundaries from an external source
        // Using the US Census Bureau's cartographic boundary files
        $year = '2023';
        $resolution = '500k'; // 1:500,000 scale

        // The Census Bureau provides these files publicly
        $url = "https://raw.githubusercontent.com/plotly/datasets/master/geojson-counties-fips.json";

        try {
            $response = file_get_contents($url);
            $allCounties = json_decode($response, true);

            // Filter to only the selected state's counties
            $state = State::where('code', $stateCode)->first();
            if (!$state) {
                return response()->json(['error' => 'State not found'], 404);
            }

            $stateFips = $state->fips_code;

            // Filter counties by state FIPS code
            $filteredFeatures = array_filter($allCounties['features'], function($feature) use ($stateFips) {
                $countyFips = $feature['id'] ?? '';
                return substr($countyFips, 0, 2) === $stateFips;
            });

            return response()->json([
                'type' => 'FeatureCollection',
                'features' => array_values($filteredFeatures),
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load county data'], 500);
        }
    }
}
