{{-- Reusable form fields for create/edit pages --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Temperature (°C)</label>
    <input type="number" step="0.01" name="temperature" class="form-control form-control-lg rounded-3" value="{{ old('temperature', $sensorData->temperature ?? '') }}" required>
    @error('temperature') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Humidity (%)</label>
    <input type="number" step="0.01" name="humidity" class="form-control form-control-lg rounded-3" value="{{ old('humidity', $sensorData->humidity ?? '') }}" required>
    @error('humidity') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Soil Moisture (%)</label>
    <input type="number" step="0.01" name="soil_moisture" class="form-control form-control-lg rounded-3" value="{{ old('soil_moisture', $sensorData->soil_moisture ?? '') }}" required>
    @error('soil_moisture') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Rain Status</label>
    <select name="rain_status" class="form-select form-select-lg rounded-3" required>
        <option value="">Select Rain Status</option>
        <option value="Rain" {{ old('rain_status', $sensorData->rain_status ?? '') === 'Rain' ? 'selected' : '' }}>Rain</option>
        <option value="No Rain" {{ old('rain_status', $sensorData->rain_status ?? '') === 'No Rain' ? 'selected' : '' }}>No Rain</option>
    </select>
    @error('rain_status') <small class="text-danger">{{ $message }}</small> @enderror
</div>
