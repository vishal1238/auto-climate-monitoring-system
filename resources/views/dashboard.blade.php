@extends('layouts.main')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
    @php
        $weatherIconClass = match (strtolower($weatherData['condition'] ?? '')) {
            'clear' => 'fa-sun text-warning',
            'clouds' => 'fa-cloud text-secondary',
            'rain', 'drizzle' => 'fa-cloud-rain text-primary',
            'thunderstorm' => 'fa-cloud-bolt text-warning',
            'snow' => 'fa-snowflake text-info',
            default => 'fa-cloud-sun text-success'
        };
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="glass-card p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-semibold">Live Weather (API)</h5>
                    <span class="badge text-bg-light">
                        <i class="fa-solid fa-location-dot text-success me-1"></i>
                        {{ $weatherData['city'] ?? config('services.weather.city', 'Jaipur') }}
                    </span>
                </div>

                @if($weatherData)
                    <div class="row g-3">
                        <div class="col-sm-6 col-xl">
                            <div class="glass-card p-3 h-100">
                                <small class="text-muted d-block">Temperature</small>
                                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-temperature-high text-danger me-1"></i>{{ $weatherData['temperature'] }}°C</h4>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl">
                            <div class="glass-card p-3 h-100">
                                <small class="text-muted d-block">Humidity</small>
                                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-droplet text-primary me-1"></i>{{ $weatherData['humidity'] }}%</h4>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl">
                            <div class="glass-card p-3 h-100">
                                <small class="text-muted d-block">Condition</small>
                                <h4 class="mb-0 fw-bold"><i class="fa-solid {{ $weatherIconClass }} me-1"></i>{{ $weatherData['condition'] }}</h4>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl">
                            <div class="glass-card p-3 h-100">
                                <small class="text-muted d-block">Wind Speed</small>
                                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-wind text-info me-1"></i>{{ $weatherData['wind_speed'] }} km/h</h4>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl">
                            <div class="glass-card p-3 h-100">
                                <small class="text-muted d-block">City</small>
                                <h4 class="mb-0 fw-bold"><i class="fa-solid fa-city text-success me-1"></i>{{ $weatherData['city'] }}</h4>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        Weather data unavailable: {{ $weatherError ?? 'Please check WEATHER_API_KEY in your .env file.' }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($weatherRecommendations))
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="glass-card p-3">
                    <h6 class="fw-semibold mb-2"><i class="fa-solid fa-lightbulb text-warning me-1"></i> Smart Weather Recommendations</h6>
                    <div class="d-grid gap-2">
                        @foreach($weatherRecommendations as $recommendation)
                            <div class="border rounded-3 bg-white p-2">
                                <i class="fa-solid fa-circle-check text-success me-2"></i>{{ $recommendation }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="glass-card p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-semibold"><i class="fa-solid fa-calendar-week text-success me-2"></i>7-Day Weather Forecast</h5>
                    <span class="badge text-bg-light">{{ config('services.weather.city', 'Jaipur') }}</span>
                </div>

                @if(!empty($forecastDays))
                    <div class="row g-3">
                        @foreach($forecastDays as $day)
                            <div class="col-6 col-md-4 col-xl">
                                <div class="glass-card p-3 h-100 text-center">
                                    <small class="text-muted d-block">{{ $day['label'] }}</small>
                                    <strong class="d-block">{{ $day['full_date'] }}</strong>
                                    <i class="fa-solid {{ $day['icon'] }} fa-lg my-2 text-success"></i>
                                    <div class="small text-muted mb-1">{{ $day['condition'] }}</div>
                                    <div class="fw-bold">{{ $day['temp_max'] }}° / {{ $day['temp_min'] }}°</div>
                                    <div class="small mt-2"><i class="fa-solid fa-cloud-rain text-primary"></i> {{ $day['rain_probability'] }}%</div>
                                    <div class="small"><i class="fa-solid fa-wind text-info"></i> {{ $day['wind_speed'] }} km/h</div>
                                    <div class="small"><i class="fa-solid fa-sun text-warning"></i> UV {{ $day['uv_index'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        Forecast unavailable: {{ $forecastError ?? 'Unable to load forecast data.' }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="glass-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Sensor Temperature</small>
                        <h4 class="fw-bold mb-0">{{ $latestData?->temperature ?? 'N/A' }} <span class="text-muted fs-6">°C</span></h4>
                    </div>
                    <span class="badge text-bg-danger rounded-pill"><i class="fa-solid fa-temperature-high"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="glass-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Sensor Humidity</small>
                        <h4 class="fw-bold mb-0">{{ $latestData?->humidity ?? 'N/A' }} <span class="text-muted fs-6">%</span></h4>
                    </div>
                    <span class="badge text-bg-primary rounded-pill"><i class="fa-solid fa-droplet"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="glass-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Soil Moisture (Manual)</small>
                        <h4 class="fw-bold mb-0">{{ $latestData?->soil_moisture ?? 'N/A' }} <span class="text-muted fs-6">%</span></h4>
                    </div>
                    <span class="badge text-bg-success rounded-pill"><i class="fa-solid fa-seedling"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="glass-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Pump Status</small>
                        <h4 class="fw-bold mb-0">{{ $pumpStatus }}</h4>
                    </div>
                    <span class="badge text-bg-{{ $pumpStatus === 'ON' ? 'success' : 'secondary' }} rounded-pill">
                        <i class="fa-solid fa-faucet-drip"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="glass-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-semibold">Climate Trend Chart</h5>
                    <span class="badge text-bg-light">Last 7 Records</span>
                </div>
                <div style="height: 320px;">
                    <canvas id="climateChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card p-3 mb-4">
                <h5 class="fw-semibold mb-3">Irrigation Pump Control</h5>
                <p class="mb-3">Current Status: <span class="badge bg-{{ $pumpStatus === 'ON' ? 'success' : 'secondary' }}">{{ $pumpStatus }}</span></p>
                <form method="POST" action="{{ route('pump-status.update') }}" class="d-flex gap-2">
                    @csrf
                    <button type="submit" name="status" value="ON" class="btn btn-green flex-fill"><i class="fa-solid fa-toggle-on me-1"></i> Pump ON</button>
                    <button type="submit" name="status" value="OFF" class="btn btn-outline-secondary flex-fill"><i class="fa-solid fa-toggle-off me-1"></i> Pump OFF</button>
                </form>
            </div>

            <div class="glass-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-semibold mb-0">Recent Alerts</h5>
                    <a href="{{ route('alerts.index') }}" class="small text-success text-decoration-none">View all</a>
                </div>
                <div class="d-grid gap-2">
                    @forelse($alerts as $alert)
                        <div class="border rounded-3 p-2 bg-white">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                <span>{{ $alert->message }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small">No alerts yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-card p-3">
                <h6 class="text-muted mb-1">Latest Rain Status</h6>
                <h4 class="fw-bold mb-0">{{ $latestData?->rain_status ?? 'N/A' }}</h4>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-card p-3">
                <h6 class="text-muted mb-1">Latest Data Time</h6>
                <h4 class="fw-bold mb-0">{{ $latestData?->created_at ?? 'N/A' }}</h4>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const chartLabels = @json($chartLabels);
        const temperatureData = @json($temperatureData);
        const humidityData = @json($humidityData);
        const soilData = @json($soilData);

        const climateChart = document.getElementById('climateChart');

        new Chart(climateChart, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Temperature (°C)',
                        data: temperatureData,
                        borderColor: '#dc3545',
                        fill: true,
                        backgroundColor: 'rgba(220,53,69,0.08)',
                        tension: 0.3
                    },
                    {
                        label: 'Humidity (%)',
                        data: humidityData,
                        borderColor: '#0d6efd',
                        fill: true,
                        backgroundColor: 'rgba(13,110,253,0.08)',
                        tension: 0.3
                    },
                    {
                        label: 'Soil Moisture (%)',
                        data: soilData,
                        borderColor: '#198754',
                        fill: true,
                        backgroundColor: 'rgba(25,135,84,0.08)',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
@endpush
