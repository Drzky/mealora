<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DriverVerificationController extends Controller
{
    /**
     * Menampilkan daftar pendaftaran Driver.
     */
    public function index(Request $request): View
    {
        // Statistik Driver
        $totalDrivers = Driver::count();

        $pendingDrivers = Driver::where('status', 'pending')->count();

        $activeDrivers = Driver::where('status', 'active')->count();

        $rejectedDrivers = Driver::where('status', 'rejected')->count();

        $availableDrivers = Driver::where('is_available', true)->count();

        // Query data Driver
        $query = Driver::with('user')->latest();

        // Pencarian Driver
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

        // Filter status
        if ($request->filled('status')) {
            $status = $request->input('status');

            if (in_array($status, ['pending', 'active', 'rejected'])) {
                $query->where('status', $status);
            }
        }

        // Data pagination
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
     * Menampilkan detail pendaftaran Driver.
     */
    public function show(Driver $driver): View
    {
        $driver->load('user');

        return view(
            'mealora.admin.drivers.show',
            compact('driver')
        );
    }


    /**
     * Menyetujui pendaftaran Driver.
     */
    public function approve(Driver $driver): RedirectResponse
    {
        if ($driver->status === 'active') {
            return redirect()
                ->route('admin.drivers.show', $driver->id)
                ->with('success', 'Driver sudah disetujui sebelumnya.');
        }

        if ($driver->status === 'rejected') {
            return back()->with(
                'error',
                'Driver yang sudah ditolak tidak dapat langsung disetujui.'
            );
        }

        DB::transaction(function () use ($driver) {

            $driver->update([
                'status' => 'active',
                'is_available' => false,
                'rejection_reason' => null,
            ]);

            // Pastikan akun pengguna aktif.
            if ($driver->user) {
                $driver->user->update([
                    'is_active' => true,
                ]);
            }
        });

        return redirect()
            ->route('admin.drivers.show', $driver->id)
            ->with(
                'success',
                'Pendaftaran Driver berhasil disetujui. Driver sekarang dapat login dan mengakses dashboard.'
            );
    }


    /**
     * Menolak pendaftaran Driver.
     */
    public function reject(
        Request $request,
        Driver $driver
    ): RedirectResponse {

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ], [
            'rejection_reason.required' =>
                'Alasan penolakan wajib diisi.',

            'rejection_reason.min' =>
                'Alasan penolakan minimal 5 karakter.',

            'rejection_reason.max' =>
                'Alasan penolakan maksimal 1000 karakter.',
        ]);

        if ($driver->status === 'active') {
            return back()->with(
                'error',
                'Driver yang sudah aktif tidak dapat ditolak melalui proses verifikasi.'
            );
        }

        DB::transaction(function () use ($driver, $validated) {

            $driver->update([
                'status' => 'rejected',
                'is_available' => false,
                'rejection_reason' => $validated['rejection_reason'],
            ]);

        });

        return redirect()
            ->route('admin.drivers.show', $driver->id)
            ->with(
                'success',
                'Pendaftaran Driver berhasil ditolak. Alasan penolakan berhasil disimpan.'
            );
    }
}