<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\SensorData;
use Illuminate\Http\Request;

class SensorDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        $sensorData = SensorData::query()
            ->when($search, function ($query, $searchTerm) {
                // Basic keyword search for beginner-friendly filtering.
                $query->where('rain_status', 'like', "%{$searchTerm}%")
                    ->orWhere('temperature', 'like', "%{$searchTerm}%")
                    ->orWhere('humidity', 'like', "%{$searchTerm}%")
                    ->orWhere('soil_moisture', 'like', "%{$searchTerm}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('sensor_data.index', compact('sensorData', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sensor_data.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validateSensorData($request);
        $sensorRecord = SensorData::create($validatedData);

        $this->generateAlerts($sensorRecord);

        return redirect()->route('sensor-data.index')
            ->with('success', 'Sensor data added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SensorData $sensorData)
    {
        return view('sensor_data.edit', compact('sensorData'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SensorData $sensorData)
    {
        $validatedData = $this->validateSensorData($request);
        $sensorData->update($validatedData);

        $this->generateAlerts($sensorData);

        return redirect()->route('sensor-data.index')
            ->with('success', 'Sensor data updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SensorData $sensorData)
    {
        $sensorData->delete();

        return redirect()->route('sensor-data.index')
            ->with('success', 'Sensor data deleted successfully.');
    }

    /**
     * Basic validation rules for beginner readability.
     */
    private function validateSensorData(Request $request): array
    {
        return $request->validate([
            'temperature' => ['required', 'numeric'],
            'humidity' => ['required', 'numeric'],
            'soil_moisture' => ['required', 'numeric'],
            'rain_status' => ['required', 'in:Rain,No Rain'],
        ]);
    }

    /**
     * Create simple alerts from latest record values.
     */
    private function generateAlerts(SensorData $sensorData): void
    {
        if ($sensorData->soil_moisture < 30) {
            Alert::create(['message' => 'Low Soil Moisture']);
        }

        if ($sensorData->temperature > 40) {
            Alert::create(['message' => 'High Temperature']);
        }
    }
}
