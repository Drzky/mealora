<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class TrackingController extends Controller
{
    /**
     * Mengambil profil Driver yang sedang login.
     */
    private function getDriver(Request $request): Driver
    {
        return Driver::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->firstOrFail();
    }

    /**
     * Memperbarui koordinat lokasi Driver.
     */
    public function updateLocation(Request $request): JsonResponse|RedirectResponse
    {
        $driver = $this->getDriver($request);

        $validated = $request->validate([
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
        ], [
            'latitude.required' => 'Lokasi latitude wajib dikirim.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Nilai latitude tidak valid.',
            'longitude.required' => 'Lokasi longitude wajib dikirim.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Nilai longitude tidak valid.',
        ]);

        $driver->update([
            'current_latitude' => $validated['latitude'],
            'current_longitude' => $validated['longitude'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'last_location_at' => now(),
            'location_updated_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lokasi Driver berhasil diperbarui.',
                'location' => [
                    'latitude' => $driver->current_latitude,
                    'longitude' => $driver->current_longitude,
                    'updated_at' => $driver->last_location_at,
                ],
            ]);
        }

        return back()->with(
            'success',
            'Lokasi Driver berhasil diperbarui.'
        );
    }
}