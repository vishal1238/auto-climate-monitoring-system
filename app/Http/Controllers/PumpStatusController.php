<?php

namespace App\Http\Controllers;

use App\Models\PumpStatus;
use Illuminate\Http\Request;

class PumpStatusController extends Controller
{
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'status' => ['required', 'in:ON,OFF'],
        ]);

        PumpStatus::updateOrCreate(
            ['id' => 1],
            ['status' => $validatedData['status']]
        );

        return redirect()->route('dashboard')
            ->with('success', 'Pump status changed to ' . $validatedData['status'] . '.');
    }
}
