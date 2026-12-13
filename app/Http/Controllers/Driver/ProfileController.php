<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Mengambil profil Driver yang sedang login.
     */
    private function getDriver(Request $request): Driver
    {
        return Driver::where('user_id', $request->user()->id)
            ->firstOrFail();
    }

    /**
     * Menampilkan halaman profil Driver.
     */
    public function edit(Request $request): View
    {
        $driver = $this->getDriver($request);
        $user = $request->user();

        return view('mealora.driver.profile.edit', compact(
            'driver',
            'user'
        ));
    }

    /**
     * Memperbarui profil Driver.
     */
    public function update(Request $request): RedirectResponse
    {
        $driver = $this->getDriver($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $request->user()->id,
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
            ],
            'vehicle_type' => [
                'required',
                'in:motorcycle,car',
            ],
            'vehicle_number' => [
                'required',
                'string',
                'max:30',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'vehicle_type.required' => 'Jenis kendaraan wajib dipilih.',
            'vehicle_type.in' => 'Jenis kendaraan tidak valid.',
            'vehicle_number.required' => 'Nomor polisi kendaraan wajib diisi.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Memperbarui data akun pengguna.
        $request->user()->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Memperbarui data Driver.
        $driverData = [
            'phone' => $validated['phone'],
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_number' => strtoupper($validated['vehicle_number']),
        ];

        // Mengunggah foto profil jika ada foto baru.
        if ($request->hasFile('photo')) {
            if (
                $driver->photo &&
                Storage::disk('public')->exists($driver->photo)
            ) {
                Storage::disk('public')->delete($driver->photo);
            }

            $driverData['photo'] = $request->file('photo')
                ->store('drivers/photos', 'public');
        }

        $driver->update($driverData);

        return redirect()
            ->route('driver.profile.edit')
            ->with('success', 'Profil Driver berhasil diperbarui.');
    }
}