<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    /**
     * Menampilkan seluruh alamat milik customer.
     */
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view(
            'mealora.customer.addresses.index',
            compact('addresses')
        );
    }

    /**
     * Menyimpan alamat baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'label' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:2000'],
            'detail' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($user, $validated, $request) {
            $isFirstAddress = !$user->addresses()->exists();

            $makeDefault = $request->boolean('is_default')
                || $isFirstAddress;

            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                ...$validated,
                'is_default' => $makeDefault,
            ]);
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    /**
     * Memperbarui alamat.
     */
    public function update(Request $request, Address $address)
    {
        $this->authorizeAddress($address);

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'label' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:2000'],
            'detail' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
        ]);

        $address->update($validated);

        if ($request->boolean('is_default')) {
            $this->setDefault($address);
        }

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    /**
     * Menghapus alamat.
     */
    public function destroy(Address $address)
    {
        $this->authorizeAddress($address);

        $user = auth()->user();
        $wasDefault = $address->is_default;

        DB::transaction(function () use ($address, $user, $wasDefault) {
            $address->delete();

            if ($wasDefault) {
                $nextAddress = $user->addresses()
                    ->latest()
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update(['is_default' => true]);
                }
            }
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil dihapus.');
    }

    /**
     * Menetapkan alamat utama.
     */
    public function setDefault(Address $address)
    {
        $this->authorizeAddress($address);

        DB::transaction(function () use ($address) {
            auth()->user()
                ->addresses()
                ->update(['is_default' => false]);

            $address->update(['is_default' => true]);
        });

        return redirect()
            ->route('customer.addresses.index')
            ->with('success', 'Alamat utama berhasil diubah.');
    }

    /**
     * Memastikan alamat milik customer yang sedang login.
     */
    private function authorizeAddress(Address $address): void
    {
        abort_unless(
            $address->user_id === auth()->id(),
            403,
            'Kamu tidak memiliki akses ke alamat ini.'
        );
    }
}