<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Positions;

class DeviceController extends Controller
{
    public function setPosition(Request $request): \Illuminate\Http\JsonResponse
    {
        $validatedData = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'device_id' => 'required|integer',
        ]);

        $device = Device::find($validatedData['device_id']);
        if (!$device) {
            return response()->json(['error' => 'Device not found', 'status' => 'error'], 404);
        }


        //store the position in the table named "positions"
        Positions::create([
            'latitude' => $validatedData['latitude'],
            'longitude' => $validatedData['longitude'],
            'device_id' => $validatedData['device_id'],
            'datetime' => now(),
        ]);


        return response()->json([
            'status' => 'success'
        ]);
    }
}
