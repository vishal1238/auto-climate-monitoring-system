<?php

namespace App\Services;

use App\Models\SensorData;
use Carbon\Carbon;

class CropRecommendationService
{
    /**
     * @return array{
     *     best_crop: string,
     *     confidence: int,
     *     season: string,
     *     summary: string,
     *     factors: list<array{label: string, value: string, status: string}>,
     *     alternatives: list<array{crop: string, score: int, reason: string}>
     * }
     */
    public function recommend(?SensorData $sensorData, ?array $weatherData): array
    {
        $temperature = (float) ($sensorData?->temperature ?? $weatherData['temperature'] ?? 28);
        $humidity = (float) ($sensorData?->humidity ?? $weatherData['humidity'] ?? 60);
        $soilMoisture = (float) ($sensorData?->soil_moisture ?? 45);
        $season = $this->currentSeason();
        $month = (int) now()->format('n');

        $candidates = $this->cropCatalog();
        $scored = [];

        foreach ($candidates as $crop) {
            $score = $this->scoreCrop($crop, $temperature, $humidity, $soilMoisture, $month);
            $scored[] = array_merge($crop, ['score' => $score]);
        }

        usort($scored, fn (array $a, array $b) => $b['score'] <=> $a['score']);

        $best = $scored[0];
        $alternatives = array_slice(array_map(fn (array $crop) => [
            'crop' => $crop['name'],
            'score' => $crop['score'],
            'reason' => $crop['reason'],
        ], $scored), 1, 3);

        return [
            'best_crop' => $best['name'],
            'confidence' => min(98, max(55, $best['score'])),
            'season' => $season,
            'summary' => sprintf(
                'Best crop for current conditions: %s. Optimized for %s with %.0f°C, %.0f%% humidity, and %.0f%% soil moisture.',
                $best['name'],
                strtolower($season),
                $temperature,
                $humidity,
                $soilMoisture
            ),
            'factors' => [
                ['label' => 'Temperature', 'value' => $temperature.'°C', 'status' => $this->factorStatus($temperature, 15, 35)],
                ['label' => 'Humidity', 'value' => $humidity.'%', 'status' => $this->factorStatus($humidity, 40, 85)],
                ['label' => 'Soil Moisture', 'value' => $soilMoisture.'%', 'status' => $this->factorStatus($soilMoisture, 30, 70)],
                ['label' => 'Season', 'value' => $season, 'status' => 'optimal'],
            ],
            'alternatives' => $alternatives,
        ];
    }

    private function currentSeason(): string
    {
        $month = (int) now()->format('n');

        return match (true) {
            in_array($month, [6, 7, 8, 9, 10], true) => 'Kharif (Monsoon)',
            in_array($month, [11, 12, 1, 2, 3], true) => 'Rabi (Winter)',
            default => 'Zaid (Summer)',
        };
    }

    /**
     * @return list<array{name: string, reason: string, temp: array{min: float, max: float, ideal: float}, humidity: array{min: float, max: float, ideal: float}, soil: array{min: float, max: float, ideal: float}, months: list<int>}>
     */
    private function cropCatalog(): array
    {
        return [
            [
                'name' => 'Wheat',
                'reason' => 'Thrives in cool Rabi season with moderate moisture.',
                'temp' => ['min' => 10, 'max' => 30, 'ideal' => 22],
                'humidity' => ['min' => 40, 'max' => 75, 'ideal' => 55],
                'soil' => ['min' => 35, 'max' => 65, 'ideal' => 50],
                'months' => [11, 12, 1, 2, 3],
            ],
            [
                'name' => 'Rice',
                'reason' => 'Needs warm, humid conditions and higher soil moisture.',
                'temp' => ['min' => 20, 'max' => 38, 'ideal' => 30],
                'humidity' => ['min' => 60, 'max' => 95, 'ideal' => 78],
                'soil' => ['min' => 55, 'max' => 90, 'ideal' => 70],
                'months' => [6, 7, 8, 9],
            ],
            [
                'name' => 'Cotton',
                'reason' => 'Suitable for warm Kharif season with moderate humidity.',
                'temp' => ['min' => 21, 'max' => 35, 'ideal' => 28],
                'humidity' => ['min' => 50, 'max' => 80, 'ideal' => 65],
                'soil' => ['min' => 40, 'max' => 70, 'ideal' => 55],
                'months' => [5, 6, 7, 8, 9],
            ],
            [
                'name' => 'Maize',
                'reason' => 'Flexible crop for moderate temperature and balanced moisture.',
                'temp' => ['min' => 18, 'max' => 32, 'ideal' => 26],
                'humidity' => ['min' => 45, 'max' => 80, 'ideal' => 62],
                'soil' => ['min' => 40, 'max' => 75, 'ideal' => 58],
                'months' => [6, 7, 8, 10, 11],
            ],
            [
                'name' => 'Mustard',
                'reason' => 'Excellent Rabi oilseed for cooler and drier conditions.',
                'temp' => ['min' => 10, 'max' => 28, 'ideal' => 20],
                'humidity' => ['min' => 35, 'max' => 70, 'ideal' => 50],
                'soil' => ['min' => 30, 'max' => 60, 'ideal' => 45],
                'months' => [10, 11, 12, 1, 2],
            ],
            [
                'name' => 'Sugarcane',
                'reason' => 'Long-duration crop preferring warm and moist soil.',
                'temp' => ['min' => 22, 'max' => 38, 'ideal' => 32],
                'humidity' => ['min' => 55, 'max' => 90, 'ideal' => 72],
                'soil' => ['min' => 50, 'max' => 85, 'ideal' => 68],
                'months' => [2, 3, 4, 5, 6, 7, 8, 9],
            ],
            [
                'name' => 'Moong (Green Gram)',
                'reason' => 'Short-duration pulse ideal for Zaid and early Kharif.',
                'temp' => ['min' => 25, 'max' => 38, 'ideal' => 30],
                'humidity' => ['min' => 40, 'max' => 75, 'ideal' => 55],
                'soil' => ['min' => 35, 'max' => 65, 'ideal' => 48],
                'months' => [3, 4, 5, 6, 7],
            ],
        ];
    }

    /**
     * @param  array{name: string, reason: string, temp: array, humidity: array, soil: array, months: list<int>}  $crop
     */
    private function scoreCrop(array $crop, float $temperature, float $humidity, float $soilMoisture, int $month): int
    {
        $tempScore = $this->rangeScore($temperature, $crop['temp']['min'], $crop['temp']['max'], $crop['temp']['ideal']);
        $humidityScore = $this->rangeScore($humidity, $crop['humidity']['min'], $crop['humidity']['max'], $crop['humidity']['ideal']);
        $soilScore = $this->rangeScore($soilMoisture, $crop['soil']['min'], $crop['soil']['max'], $crop['soil']['ideal']);
        $seasonScore = in_array($month, $crop['months'], true) ? 100 : 55;

        return (int) round(($tempScore * 0.3) + ($humidityScore * 0.25) + ($soilScore * 0.25) + ($seasonScore * 0.2));
    }

    private function rangeScore(float $value, float $min, float $max, float $ideal): int
    {
        if ($value < $min || $value > $max) {
            $distance = $value < $min ? ($min - $value) : ($value - $max);

            return max(20, 70 - (int) ($distance * 4));
        }

        $deviation = abs($value - $ideal);
        $range = max(1, ($max - $min) / 2);

        return (int) max(60, 100 - (($deviation / $range) * 40));
    }

    private function factorStatus(float $value, float $low, float $high): string
    {
        if ($value < $low) {
            return 'low';
        }

        if ($value > $high) {
            return 'high';
        }

        return 'optimal';
    }
}
