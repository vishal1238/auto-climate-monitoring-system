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

        $chartLabels = $chartRecords->isNotEmpty()
            ? $chartRecords->pluck('created_at')->map(fn ($item) => date('H:i', strtotime($item)))->all()
            : ['06:00', '09:00', '12:00', '15:00', '18:00', '21:00', '00:00'];

        $temperatureData = $chartRecords->isNotEmpty()
            ? $chartRecords->pluck('temperature')->all()
            : [28, 30, 32, 33, 31, 29, 27];

        $humidityData = $chartRecords->isNotEmpty()
            ? $chartRecords->pluck('humidity')->all()
            : [55, 58, 62, 68, 65, 60, 57];

        $soilData = $chartRecords->isNotEmpty()
            ? $chartRecords->pluck('soil_moisture')->all()
            : [38, 40, 42, 41, 39, 37, 36];

        $forecastResult = $weatherService->getSevenDayForecast();
        $forecastDays = $forecastResult['days'];
        $irrigationSuggestions = $weatherService->getIrrigationSuggestions($forecastDays);
        $weatherResult = $weatherService->getCurrentWeather();

        return view('welcome', [
            'latestData' => $latestData,
            'chartLabels' => $chartLabels,
            'temperatureData' => $temperatureData,
            'humidityData' => $humidityData,
            'soilData' => $soilData,
            'forecastDays' => $forecastDays,
            'forecastError' => $forecastResult['error'],
            'irrigationSuggestions' => $irrigationSuggestions,
            'weatherData' => $weatherResult['data'],
            'cropRecommendation' => $cropService->recommend($latestData, $weatherResult['data']),
        ]);
    }
}
