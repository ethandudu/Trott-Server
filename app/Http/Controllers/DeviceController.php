<?php

namespace App\Http\Controllers;

use App\Http\Requests\setPositionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Positions;

class DeviceController extends UserController
{
    public function getStatus(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'device_id' => 'required|integer',
        ]);
    }

    public function setPosition(setPositionRequest $request): JsonResponse
    {
        $validatedData = $request->validated();

        $device = Device::find($validatedData->device_id);
        if (!$device) {
            return response()->json(['error' => 'Device not found', 'status' => 'error'], 404);
        }


        //store the position in the table named "positions"
        Positions::create([
            'latitude' => $validatedData->latitude,
            'longitude' => $validatedData->longitude,
            'device_id' => $validatedData->device_id,
            'datetime' => now(),
        ]);


        return response()->json([
            'status' => 'success'
        ]);
    }
}
