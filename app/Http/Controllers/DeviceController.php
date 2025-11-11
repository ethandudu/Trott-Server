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
        $device = Device::findOrFail($validatedData['device_id']);
        return response()->json([
            'status' => 'success',
            'device_status' => $device->status,
        ]);
    }

    public function setPosition(setPositionRequest $request): JsonResponse
    {
        Positions::create([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'device_id' => $request->device_id,
            'datetime' => now(),
        ]);

        return response()->json([
            'status' => 'success'
        ]);
    }
}
