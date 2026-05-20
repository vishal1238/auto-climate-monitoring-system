<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    /**
     * Fetch current weather from OpenWeatherMap API.
     * Returns null when API is unavailable.
     */
    public function getCurrentWeather(): array
    {
        $apiKey = config('services.weather.key');
        $city = config('services.weather.city', 'Jaipur');

        if (blank($apiKey)) {
            return [
                'data' => null,
                'error' => 'WEATHER_API_KEY is missing.',
            ];
        }

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        if ($response->failed()) {
            $errorMessage = $response->json('message') ?? 'Weather API request failed.';

            return [
                'data' => null,
                'error' => $errorMessage,
            ];
        }

        $payload = $response->json();

        if (!isset($payload['main'], $payload['weather'][0], $payload['wind'])) {
            return [
                'data' => null,
                'error' => 'Unexpected weather API response format.',
            ];
        }

        return [
            'data' => [
                'city' => $payload['name'] ?? $city,
                'temperature' => $payload['main']['temp'] ?? null,
                'humidity' => $payload['main']['humidity'] ?? null,
                'condition' => $payload['weather'][0]['main'] ?? 'Unknown',
                'description' => $payload['weather'][0]['description'] ?? '',
                // OpenWeatherMap wind speed is in m/s. Convert to km/h.
                'wind_speed' => isset($payload['wind']['speed']) ? round($payload['wind']['speed'] * 3.6, 2) : null,
            ],
            'error' => null,
        ];
    }
}
