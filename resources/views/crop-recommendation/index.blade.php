@extends('layouts.main')

@section('title', 'Crop AI')
@section('page-title', 'AI Crop Recommendations')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="glass-card p-4 p-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge text-bg-success rounded-pill px-3 py-2">
                        <i class="fa-solid fa-robot me-1"></i> AI Analysis
                    </span>
                    <span class="badge text-bg-light">{{ $recommendation['season'] }}</span>
                </div>

                <h2 class="fw-bold mb-2">Best crop for current conditions: {{ $recommendation['best_crop'] }}</h2>
                <p class="text-muted mb-4">{{ $recommendation['summary'] }}</p>

                <div class="progress mb-2" style="height: 10px;">
                    <div class="progress-bar bg-success" style="width: {{ $recommendation['confidence'] }}%"></div>
                </div>
                <small class="text-muted">Confidence score: {{ $recommendation['confidence'] }}%</small>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-semibold mb-3">Analyzed Factors</h5>
                <div class="d-grid gap-3">
                    @foreach($recommendation['factors'] as $factor)
                        <div class="d-flex justify-content-between align-items-center border rounded-3 p-2 bg-white">
                            <div>
                                <small class="text-muted d-block">{{ $factor['label'] }}</small>
                                <strong>{{ $factor['value'] }}</strong>
                            </div>
                            <span class="badge text-bg-{{ $factor['status'] === 'optimal' ? 'success' : 'warning' }}">
                                {{ ucfirst($factor['status']) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-card p-4">
                <h5 class="fw-semibold mb-3">Alternative Crops</h5>
                <div class="d-grid gap-2">
                    @foreach($recommendation['alternatives'] as $alt)
                        <div class="border rounded-3 p-3 bg-white d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $alt['crop'] }}</strong>
                                <div class="small text-muted">{{ $alt['reason'] }}</div>
                            </div>
                            <span class="badge text-bg-light">{{ $alt['score'] }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="glass-card p-4">
                <h5 class="fw-semibold mb-3">Live Input Data</h5>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li class="border rounded-3 p-2 bg-white">
                        <i class="fa-solid fa-temperature-high text-danger me-2"></i>
                        Sensor Temperature: <strong>{{ $latestData?->temperature ?? 'N/A' }}°C</strong>
                    </li>
                    <li class="border rounded-3 p-2 bg-white">
                        <i class="fa-solid fa-droplet text-primary me-2"></i>
                        Sensor Humidity: <strong>{{ $latestData?->humidity ?? 'N/A' }}%</strong>
                    </li>
                    <li class="border rounded-3 p-2 bg-white">
                        <i class="fa-solid fa-seedling text-success me-2"></i>
                        Soil Moisture: <strong>{{ $latestData?->soil_moisture ?? 'N/A' }}%</strong>
                    </li>
                    <li class="border rounded-3 p-2 bg-white">
                        <i class="fa-solid fa-cloud text-info me-2"></i>
                        Weather API: <strong>{{ $weatherData['condition'] ?? ($weatherError ?? 'Unavailable') }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
