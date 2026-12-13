<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman edit profil Merchant.
     */
    public function edit()
    {
        $user = auth()->user();
        $merchant = $user->merchant;

        abort_unless($merchant, 404, 'Data toko tidak ditemukan.');

        return view(
            'mealora.merchant.profile.edit',
            compact('user', 'merchant')
        );
    }

    /**
     * Menyimpan perubahan profil pemilik dan toko.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $merchant = $user->merchant;

        abort_unless($merchant, 404, 'Data toko tidak ditemukan.');

        $validated = $request->validate([
            // INFORMASI PEMILIK
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],

            // INFORMASI TOKO
            'store_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'merchant_phone' => ['nullable', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:2000'],

            // LOGO
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // JAM OPERASIONAL
            'opening_time' => ['nullable', 'date_format:H:i'],
            'closing_time' => ['nullable', 'date_format:H:i'],
        ]);

        $oldLogo = $merchant->logo;
        $newLogo = null;

        DB::beginTransaction();

        try {
            // UPDATE INFORMASI PEMILIK
            $user->name = $validated['name'];
            $user->phone = $validated['phone'] ?? null;
            $user->save();

            // UPDATE INFORMASI TOKO
            $merchant->store_name = $validated['store_name'];
            $merchant->description = $validated['description'] ?? null;
            $merchant->phone = $validated['merchant_phone'] ?? null;
            $merchant->city = $validated['city'];
            $merchant->address = $validated['address'];
            $merchant->opening_time = $validated['opening_time'] ?? null;
            $merchant->closing_time = $validated['closing_time'] ?? null;

            // UPLOAD LOGO BARU JIKA DIPILIH
            if ($request->hasFile('logo')) {
                $newLogo = $request->file('logo')
                    ->store('merchants/logos', 'public');

                $merchant->logo = $newLogo;
            }

            $merchant->save();

            DB::commit();

            // HAPUS LOGO LAMA SETELAH DATA BERHASIL DISIMPAN
            if ($newLogo && $oldLogo && $oldLogo !== $newLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            return redirect()
                ->route('merchant.profile.index')
                ->with('success', 'Profil toko berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();

            // HAPUS FILE BARU JIKA PENYIMPANAN GAGAL
            if ($newLogo) {
                Storage::disk('public')->delete($newLogo);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Profil gagal diperbarui. Silakan coba kembali.');
        }
    }
}