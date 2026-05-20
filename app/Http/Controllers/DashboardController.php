<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\PumpStatus;
use App\Models\SensorData;
use App\Services\WeatherService;

class DashboardController extends Controller
{
    public function index(WeatherService $weatherService)
    {
        $latestData = SensorData::latest('id')->first();
        $alerts = Alert::latest('id')->take(5)->get();
        $pumpStatus = PumpStatus::first()?->status ?? 'OFF';
        $weatherResult = $weatherService->getCurrentWeather();
        $weatherData = $weatherResult['data'];
        $weatherError = $weatherResult['error'];
        $forecastResult = $weatherService->getSevenDayForecast();
        $forecastDays = $forecastResult['days'];
        $forecastError = $forecastResult['error'];
        $weatherRecommendations = $weatherService->getIrrigationSuggestions($forecastDays);

        if ($weatherData) {
            if (($weatherData['temperature'] ?? 0) > 40) {
                $weatherRecommendations[] = 'High temperature detected. Keep irrigation water ready.';
            }

            if (str_contains(strtolower($weatherData['condition'] ?? ''), 'rain')) {
                $weatherRecommendations[] = 'Rain detected. Irrigation OFF is recommended.';
            }
        }

        $weatherRecommendations = array_values(array_unique($weatherRecommendations));

        // Keep charts simple: show the latest 7 records.
        $chartRecords = SensorData::latest('id')->take(7)->get()->reverse()->values();

        return view('dashboard', [
            'latestData' => $latestData,
            'alerts' => $alerts,
            'pumpStatus' => $pumpStatus,
            'chartLabels' => $chartRecords->pluck('created_at')->map(fn ($item) => date('d M H:i', strtotime($item)))->all(),
            'temperatureData' => $chartRecords->pluck('temperature')->all(),
            'humidityData' => $chartRecords->pluck('humidity')->all(),
            'soilData' => $chartRecords->pluck('soil_moisture')->all(),
            'weatherData' => $weatherData,
            'weatherError' => $weatherError,
            'weatherRecommendations' => $weatherRecommendations,
            'forecastDays' => $forecastDays,
            'forecastError' => $forecastError,
        ]);
    }
}
