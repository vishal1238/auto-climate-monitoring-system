<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use App\Services\CropRecommendationService;
use App\Services\WeatherService;

class CropRecommendationController extends Controller
{
    public function index(WeatherService $weatherService, CropRecommendationService $cropService)
    {
        $latestData = SensorData::latest('id')->first();
        $weatherResult = $weatherService->getCurrentWeather();
        $recommendation = $cropService->recommend($latestData, $weatherResult['data']);

        return view('crop-recommendation.index', [
            'latestData' => $latestData,
            'weatherData' => $weatherResult['data'],
            'weatherError' => $weatherResult['error'],
            'recommendation' => $recommendation,
        ]);
    }
}
