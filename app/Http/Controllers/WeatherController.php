<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WeatherController extends Controller
{
    private array $forecasts;

    public function __construct()
    {
        $this->forecasts = $this->generateWeatherData(100000);
    }

    public function getWeather(Request $request)
    {
        $summary = $request->query('summary');
        $minTemp = $request->query('min_temp');
        $maxTemp = $request->query('max_temp');

        $results = [];
        $tempSum = 0;
        $matched = 0;

        foreach ($this->forecasts as $forecast) {
            if ($summary && stripos($forecast['summary'], $summary) === false) {
                continue;
            }

            if ($minTemp !== null && $forecast['temperature_c'] < (int) $minTemp) {
                continue;
            }

            if ($maxTemp !== null && $forecast['temperature_c'] > (int) $maxTemp) {
                continue;
            }

            $results[] = $forecast;
            $tempSum += $forecast['temperature_c'];
            $matched++;
        }

        $avg = $matched > 0 ? $tempSum / $matched : 0;

        return response()->json([
            'count' => count($results),
            'average_temperature' => $avg,
            'data' => $results,
        ]);
    }

    private function generateWeatherData(int $count): array
    {
        $summaries = ["Sunny", "Cloudy", "Rainy", "Hot", "Windy", "Storm", "Snowy"];
        $data = [];
        $now = time();

        for ($i = 0; $i < $count; $i++) {
            $data[] = [
                'date' => date('Y-m-d', strtotime("+$i days", $now)),
                'temperature_c' => rand(-10, 40),
                'summary' => $summaries[array_rand($summaries)],
            ];
        }

        return $data;
    }
}
