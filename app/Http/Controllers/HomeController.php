<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use App\Services\CropRecommendationService;
use App\Services\WeatherService;

class HomeController extends Controller
{
    public function index(WeatherService $weatherService, CropRecommendationService $cropService)
    {
        $latestData = SensorData::latest('id')->first();
        $chartRecords = SensorData::latest('id')->take(7)->get()->reverse()->values();
        $forecastResult = $weatherService->getSevenDayForecast();
        $forecastDays = $forecastResult['days'];
        $irrigationSuggestions = $weatherService->getIrrigationSuggestions($forecastDays);
        $weatherResult = $weatherService->getCurrentWeather();

        return view('welcome', [
            'latestData' => $latestData,
            'chartLabels' => $chartRecords->pluck('created_at')->map(fn ($item) => date('H:i', strtotime($item)))->all(),
            'temperatureData' => $chartRecords->pluck('temperature')->all(),
            'humidityData' => $chartRecords->pluck('humidity')->all(),
            'soilData' => $chartRecords->pluck('soil_moisture')->all(),
            'forecastDays' => $forecastDays,
            'forecastError' => $forecastResult['error'],
            'irrigationSuggestions' => $irrigationSuggestions,
            'weatherData' => $weatherResult['data'],
            'cropRecommendation' => $cropService->recommend($latestData, $weatherResult['data']),
        ]);
    }
}
