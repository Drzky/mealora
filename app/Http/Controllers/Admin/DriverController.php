<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DriverController extends Controller
{
    /**
     * Menampilkan daftar driver dan statistik.
     */
    public function index(Request $request): View
    {
        $totalDrivers = Driver::count();
        $pendingDrivers = Driver::where('status', 'pending')->count();
        $activeDrivers = Driver::where('status', 'active')->count();
        $rejectedDrivers = Driver::where('status', 'rejected')->count();
        $availableDrivers = Driver::where('is_available', true)->count();

        $query = Driver::with('user')->latest();

        // Pencarian driver
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                    ->orWhere('vehicle_type', 'like', "%{$search}%")
                    ->orWhere('vehicle_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status verifikasi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter ketersediaan driver
        if ($request->filled('availability')) {
            $query->where(
                'is_available',
                $request->availability === 'available'
            );
        }

        $drivers = $query->paginate(10)->withQueryString();

        return view('mealora.admin.drivers.index', compact(
            'totalDrivers',
            'pendingDrivers',
            'activeDrivers',
            'rejectedDrivers',
            'availableDrivers',
            'drivers'
        ));
    }

    /**
     * Menampilkan detail driver.
     */
    public function show(Driver $driver): View
    {
        $driver->load('user');

        return view('mealora.admin.drivers.show', compact('driver'));
    }

    /**
     * Menampilkan form edit driver.
     */
    public function edit(Driver $driver): View
    {
        $driver->load('user');

        return view('mealora.admin.drivers.edit', compact('driver'));
    }

    /**
     * Memperbarui data driver.
     */
    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($driver->user_id),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'vehicle_type' => ['required', 'string', 'max:50'],
            'vehicle_number' => ['required', 'string', 'max:20'],
            'status' => ['required', Rule::in(['pending', 'active', 'rejected'])],
            'is_available' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $driver) {
            $driver->update([
                'phone' => $validated['phone'],
                'vehicle_type' => $validated['vehicle_type'],
                'vehicle_number' => $validated['vehicle_number'],
                'status' => $validated['status'],
                'is_available' => $validated['is_available'] ?? false,
            ]);

            if ($driver->user) {
                $userData = [];

                if (isset($validated['name'])) {
                    $userData['name'] = $validated['name'];
                }

                if (isset($validated['email'])) {
                    $userData['email'] = $validated['email'];
                }

                if (!empty($userData)) {
                    $driver->user->update($userData);
                }
            }
        });

        return redirect()
            ->route('admin.drivers.show', $driver->id)
            ->with('success', 'Data driver berhasil diperbarui.');
    }

    /**
     * Menghapus profil driver.
     * Akun terkait dikembalikan menjadi customer.
     */
    public function destroy(Driver $driver): RedirectResponse
    {
        DB::transaction(function () use ($driver) {
            $user = $driver->user;

            $driver->delete();

            if ($user) {
                $user->update([
                    'role' => 'customer',
                ]);
            }
        });

        return redirect()
            ->route('admin.drivers.index')
            ->with('success', 'Profil driver berhasil dihapus.');
    }
}