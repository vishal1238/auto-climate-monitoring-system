<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherService
{
    /**
     * Fetch current weather from OpenWeatherMap API.
     *
     * @return array{data: ?array, error: ?string}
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

        $response = Http::timeout(10)->get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
        ]);

        if ($response->failed()) {
            return [
                'data' => null,
                'error' => $response->json('message') ?? 'Weather API request failed.',
            ];
        }

        $payload = $response->json();

        if (! isset($payload['main'], $payload['weather'][0], $payload['wind'])) {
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
                'wind_speed' => isset($payload['wind']['speed']) ? round($payload['wind']['speed'] * 3.6, 1) : null,
            ],
            'error' => null,
        ];
    }

    /**
     * @return array{days: list<array>, error: ?string}
     */
    public function getSevenDayForecast(): array
    {
        $city = config('services.weather.city', 'Jaipur');
        $coordinates = $this->resolveCoordinates($city);

        if (! $coordinates) {
            return ['days' => [], 'error' => 'Could not resolve city coordinates for forecast.'];
        }

        $cacheKey = 'weather.forecast.'.md5($city);

        return Cache::remember($cacheKey, now()->addHour(), function () use ($coordinates) {
            $response = Http::timeout(12)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max,wind_speed_10m_max,uv_index_max',
                'timezone' => 'auto',
                'forecast_days' => 7,
            ]);

            if ($response->failed()) {
                return ['days' => [], 'error' => 'Forecast API request failed.'];
            }

            $daily = $response->json('daily');

            if (! is_array($daily) || empty($daily['time'])) {
                return ['days' => [], 'error' => 'Unexpected forecast response format.'];
            }

            $days = [];

            foreach ($daily['time'] as $index => $date) {
                $days[] = [
                    'date' => $date,
                    'label' => Carbon::parse($date)->format('D'),
                    'full_date' => Carbon::parse($date)->format('M j'),
                    'temp_max' => round($daily['temperature_2m_max'][$index] ?? 0, 1),
                    'temp_min' => round($daily['temperature_2m_min'][$index] ?? 0, 1),
                    'rain_mm' => round($daily['precipitation_sum'][$index] ?? 0, 1),
                    'rain_probability' => (int) round($daily['precipitation_probability_max'][$index] ?? 0),
                    'wind_speed' => round($daily['wind_speed_10m_max'][$index] ?? 0, 1),
                    'uv_index' => round($daily['uv_index_max'][$index] ?? 0, 1),
                    'condition' => $this->describeWeatherCode((int) ($daily['weather_code'][$index] ?? 0)),
                    'icon' => $this->weatherCodeIcon((int) ($daily['weather_code'][$index] ?? 0)),
                ];
            }

            return ['days' => $days, 'error' => null];
        });
    }

    /**
     * @return list<string>
     */
    public function getIrrigationSuggestions(?array $forecastDays = null): array
    {
        $forecastDays ??= $this->getSevenDayForecast()['days'];
        $suggestions = [];

        if (count($forecastDays) < 2) {
            return $suggestions;
        }

        $tomorrow = $forecastDays[1];

        $tomorrowRainy = ($tomorrow['rain_probability'] ?? 0) >= 30
            || ($tomorrow['rain_mm'] ?? 0) >= 1
            || str_contains(strtolower($tomorrow['condition'] ?? ''), 'rain')
            || str_contains(strtolower($tomorrow['condition'] ?? ''), 'shower')
            || str_contains(strtolower($tomorrow['condition'] ?? ''), 'drizzle');

        if ($tomorrowRainy) {
            $suggestions[] = sprintf(
                'Do not irrigate tomorrow (%s) due to expected rainfall (%.0f%% chance, %.1f mm).',
                $tomorrow['full_date'],
                $tomorrow['rain_probability'],
                $tomorrow['rain_mm']
            );
        }

        if (($tomorrow['wind_speed'] ?? 0) >= 30) {
            $suggestions[] = sprintf(
                'High wind expected tomorrow (%.0f km/h). Delay sprinkler irrigation to reduce water loss.',
                $tomorrow['wind_speed']
            );
        }

        if (($tomorrow['uv_index'] ?? 0) >= 8) {
            $suggestions[] = 'Very high UV index tomorrow. Irrigate early morning to reduce crop heat stress.';
        }

        foreach (array_slice($forecastDays, 2, 2) as $day) {
            if (($day['rain_probability'] ?? 0) >= 60) {
                $suggestions[] = sprintf(
                    'Rain likely on %s (%.0f%%). Plan to skip irrigation 24 hours before.',
                    $day['full_date'],
                    $day['rain_probability']
                );
                break;
            }
        }

        return array_values(array_unique($suggestions));
    }

    /**
     * @return ?array{latitude: float, longitude: float, name: string}
     */
    private function resolveCoordinates(string $city): ?array
    {
        $cacheKey = 'weather.coords.'.md5(strtolower($city));

        return Cache::remember($cacheKey, now()->addDay(), function () use ($city) {
            $response = Http::timeout(10)->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $city,
                'count' => 1,
                'language' => 'en',
                'format' => 'json',
            ]);

            if ($response->failed()) {
                return null;
            }

            $result = $response->json('results.0');

            if (! is_array($result)) {
                return null;
            }

            return [
                'latitude' => (float) $result['latitude'],
                'longitude' => (float) $result['longitude'],
                'name' => $result['name'] ?? $city,
            ];
        });
    }

    private function describeWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear',
            in_array($code, [1, 2, 3], true) => 'Partly Cloudy',
            in_array($code, [45, 48], true) => 'Foggy',
            in_array($code, [51, 53, 55, 56, 57], true) => 'Drizzle',
            in_array($code, [61, 63, 65, 66, 67], true) => 'Rain',
            in_array($code, [71, 73, 75, 77], true) => 'Snow',
            in_array($code, [80, 81, 82], true) => 'Showers',
            in_array($code, [95, 96, 99], true) => 'Thunderstorm',
            default => 'Cloudy',
        };
    }

    private function weatherCodeIcon(int $code): string
    {
        return match (true) {
            $code === 0 => 'fa-sun',
            in_array($code, [1, 2, 3], true) => 'fa-cloud-sun',
            in_array($code, [45, 48], true) => 'fa-smog',
            in_array($code, [51, 53, 55, 56, 57, 61, 63, 65, 66, 67, 80, 81, 82], true) => 'fa-cloud-rain',
            in_array($code, [71, 73, 75, 77], true) => 'fa-snowflake',
            in_array($code, [95, 96, 99], true) => 'fa-cloud-bolt',
            default => 'fa-cloud',
        };
    }
}
