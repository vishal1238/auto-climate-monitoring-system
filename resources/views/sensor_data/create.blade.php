@extends('layouts.main')
@section('title', 'Add Sensor Data')
@section('page-title', 'Add Sensor Data')

@section('content')
    <div class="glass-card p-3 p-lg-4">
        <h4 class="mb-3 fw-bold">Add Sensor Data</h4>
        <p class="text-muted mb-4">Enter the latest field conditions to keep monitoring accurate.</p>
        <div class="bg-white rounded-4 p-3 p-lg-4 shadow-sm">
            <form method="POST" action="{{ route('sensor-data.store') }}">
                @csrf
                @include('sensor_data.form')
                <button class="btn btn-green px-4">Save</button>
                <a href="{{ route('sensor-data.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </form>
        </div>
    </div>
@endsection
