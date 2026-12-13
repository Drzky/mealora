<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menyimpan foto profil customer.
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'profile_photo.required' => 'Silakan pilih foto profil terlebih dahulu.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'profile_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

        // Simpan foto baru ke storage public.
        $newPhoto = $request->file('profile_photo')
            ->store('profile-photos', 'public');

        // Hapus foto lama jika tersedia.
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Simpan lokasi foto ke database.
        $user->profile_photo = $newPhoto;
        $user->save();

        return redirect()
            ->route('customer.profile.index')
            ->with('success', 'Foto profil berhasil diperbarui!');
    }

    /**
     * Memperbarui informasi pribadi customer.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('customer.profile.index')
            ->with('success', 'Informasi profil berhasil diperbarui!');
    }

    /**
     * Memperbarui alamat customer.
     */
    public function updateAddress(Request $request)
    {
        $validated = $request->validate([
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        // Pastikan kolom address tersedia pada tabel users.
        $user->address = $validated['address'] ?? null;
        $user->save();

        return redirect()
            ->route('customer.profile.index')
            ->with('success', 'Alamat pengiriman berhasil diperbarui!');
    }
}
