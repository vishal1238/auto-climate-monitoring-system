@extends('layouts.main')
@section('title', 'Edit Sensor Data')
@section('page-title', 'Edit Sensor Data')

@section('content')
    <div class="glass-card p-3 p-lg-4">
        <h4 class="mb-3 fw-bold">Edit Sensor Data</h4>
        <p class="text-muted mb-4">Update record values to keep analytics and alerts accurate.</p>
        <div class="bg-white rounded-4 p-3 p-lg-4 shadow-sm">
            <form method="POST" action="{{ route('sensor-data.update', $sensorData) }}">
                @csrf
                @method('PUT')
                @include('sensor_data.form')
                <button class="btn btn-green px-4">Update</button>
                <a href="{{ route('sensor-data.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </form>
        </div>
    </div>
@endsection
