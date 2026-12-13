<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    /**
     * Nilai default seluruh pengaturan MEALORA.
     */
    private function defaults(): array
    {
        return [
            'platform_name' => 'MEALORA',
            'platform_email' => '',
            'platform_phone' => '',
            'timezone' => 'Asia/Jakarta',
            'platform_description' => '',
            'platform_address' => '',
            'platform_logo' => '',
            'primary_color' => '#1769c7',
            'secondary_color' => '#54c7ff',

            'merchant_commission' => '10',
            'service_fee' => '0',
            'base_shipping_fee' => '0',
            'minimum_order' => '0',
            'service_fee_enabled' => '0',

            'merchant_registration' => '1',
            'merchant_verification' => '1',
            'product_moderation' => '0',

            'driver_registration' => '1',
            'driver_verification' => '1',
            'driver_tracking' => '0',

            'payment_expiry_minutes' => '30',
            'cancellation_limit_minutes' => '15',
            'customer_cancellation' => '1',

            'notify_merchant_registration' => '1',
            'notify_new_order' => '1',
            'notify_payment' => '1',

            'email_verification' => '0',
            'admin_activity_log' => '1',

            'maintenance_mode' => '0',
            'maintenance_message' => 'MEALORA sedang melakukan pemeliharaan. Silakan kembali beberapa saat lagi.',
        ];
    }

    /**
     * Mengambil seluruh pengaturan dari database.
     */
    private function getSettings(): array
    {
        $settings = $this->defaults();

        $savedSettings = DB::table('settings')->pluck('value', 'key');

        foreach ($savedSettings as $key => $value) {
            if (array_key_exists($key, $settings)) {
                $settings[$key] = $value;
            }
        }

        return $settings;
    }

    /**
     * Menampilkan halaman pengaturan.
     */
    public function index(): View
    {
        $settings = $this->getSettings();

        return view('mealora.admin.settings.index', compact('settings'));
    }

    /**
     * Menyimpan seluruh pengaturan.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:255'],
            'platform_email' => ['nullable', 'email', 'max:255'],
            'platform_phone' => ['nullable', 'string', 'max:30'],
            'timezone' => [
                'required',
                Rule::in([
                    'Asia/Jakarta',
                    'Asia/Makassar',
                    'Asia/Jayapura',
                ]),
            ],
            'platform_description' => ['nullable', 'string', 'max:2000'],
            'platform_address' => ['nullable', 'string', 'max:1000'],

            'platform_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],

            'merchant_commission' => ['required', 'numeric', 'min:0', 'max:100'],
            'service_fee' => ['required', 'numeric', 'min:0'],
            'base_shipping_fee' => ['required', 'numeric', 'min:0'],
            'minimum_order' => ['required', 'numeric', 'min:0'],

            'payment_expiry_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'cancellation_limit_minutes' => ['required', 'integer', 'min:0', 'max:1440'],

            'maintenance_message' => ['nullable', 'string', 'max:2000'],
        ]);

        $checkboxFields = [
            'service_fee_enabled',
            'merchant_registration',
            'merchant_verification',
            'product_moderation',
            'driver_registration',
            'driver_verification',
            'driver_tracking',
            'customer_cancellation',
            'notify_merchant_registration',
            'notify_new_order',
            'notify_payment',
            'email_verification',
            'admin_activity_log',
            'maintenance_mode',
        ];

        $settings = $validated;

        // Checkbox yang tidak dicentang tidak dikirim oleh browser.
        foreach ($checkboxFields as $field) {
            $settings[$field] = $request->boolean($field) ? '1' : '0';
        }

        // Simpan logo jika ada file baru.
        if ($request->hasFile('platform_logo')) {
            $oldSettings = $this->getSettings();

            $logoPath = $request->file('platform_logo')
                ->store('settings', 'public');

            $settings['platform_logo'] = $logoPath;
        }

        // Hilangkan objek UploadedFile dari data yang disimpan.
        unset($settings['platform_logo_file']);

        DB::transaction(function () use ($settings) {
            foreach ($settings as $key => $value) {
                if (is_array($value) || is_object($value)) {
                    continue;
                }

                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    [
                        'value' => $value === null ? '' : (string) $value,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        // Hapus logo lama setelah logo baru berhasil disimpan.
        if (
            $request->hasFile('platform_logo') &&
            !empty($oldSettings['platform_logo'])
        ) {
            Storage::disk('public')->delete($oldSettings['platform_logo']);
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Seluruh pengaturan MEALORA berhasil disimpan.');
    }
}
