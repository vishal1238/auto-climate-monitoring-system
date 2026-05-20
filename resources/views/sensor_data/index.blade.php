@extends('layouts.main')
@section('title', 'Sensor Data')
@section('page-title', 'Sensor Data')

@section('content')
    <div class="glass-card p-3 p-lg-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Sensor Data Records</h4>
                <small class="text-muted">Track all climate records in one table.</small>
            </div>
            <a href="{{ route('sensor-data.create') }}" class="btn btn-green px-3">
                <i class="fa-solid fa-plus me-1"></i> Add Data
            </a>
        </div>

        <form method="GET" action="{{ route('sensor-data.index') }}" class="row g-2 mb-3">
            <div class="col-md-8 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-success"></i></span>
                    <input
                        type="text"
                        name="search"
                        class="form-control border-start-0"
                        placeholder="Search by temperature, humidity, soil moisture or rain status"
                        value="{{ $search ?? '' }}"
                    >
                </div>
            </div>
            <div class="col-md-4 col-lg-3 d-flex gap-2">
                <button class="btn btn-outline-success w-100" type="submit">Search</button>
                <a href="{{ route('sensor-data.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="table-responsive border rounded-4 bg-white shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Temperature</th>
                    <th>Humidity</th>
                    <th>Soil Moisture</th>
                    <th>Rain Status</th>
                    <th>Created At</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($sensorData as $row)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $row->id }}</td>
                        <td>{{ $row->temperature }} °C</td>
                        <td>{{ $row->humidity }} %</td>
                        <td>{{ $row->soil_moisture }} %</td>
                        <td>
                            <span class="badge rounded-pill bg-{{ $row->rain_status === 'Rain' ? 'primary' : 'secondary' }}">
                                {{ $row->rain_status }}
                            </span>
                        </td>
                        <td>{{ $row->created_at }}</td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('sensor-data.edit', $row) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</a>
                                <form method="POST" action="{{ route('sensor-data.destroy', $row) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this record?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No sensor data available.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $sensorData->links() }}
        </div>
    </div>
@endsection
