<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'name' => 'Diskon Pengguna Baru',
                'description' => 'Nikmati diskon 20% untuk pesanan pertamamu.',
                'code' => 'WELCOME20',
                'type' => 'percentage',
                'value' => 20,
                'minimum_purchase' => 30000,
                'maximum_discount' => 15000,
            ],
            [
                'name' => 'Hemat Makan Siang',
                'description' => 'Diskon 15% untuk menu pilihanmu.',
                'code' => 'LUNCH15',
                'type' => 'percentage',
                'value' => 15,
                'minimum_purchase' => 40000,
                'maximum_discount' => 12000,
            ],
            [
                'name' => 'Promo MEALORA 10',
                'description' => 'Potongan langsung Rp10.000.',
                'code' => 'MEALORA10',
                'type' => 'fixed',
                'value' => 10000,
                'minimum_purchase' => 40000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Diskon Favorit',
                'description' => 'Diskon 20% untuk pesanan minimal Rp50.000.',
                'code' => 'FAVORIT20',
                'type' => 'percentage',
                'value' => 20,
                'minimum_purchase' => 50000,
                'maximum_discount' => 20000,
            ],
            [
                'name' => 'Hemat Rp5 Ribu',
                'description' => 'Potongan Rp5.000 tanpa ribet.',
                'code' => 'HEMAT5',
                'type' => 'fixed',
                'value' => 5000,
                'minimum_purchase' => 25000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Food Lover',
                'description' => 'Diskon 10% untuk pecinta kuliner.',
                'code' => 'FOODLOVER10',
                'type' => 'percentage',
                'value' => 10,
                'minimum_purchase' => 30000,
                'maximum_discount' => 10000,
            ],
            [
                'name' => 'Diskon Akhir Pekan',
                'description' => 'Potongan 25% untuk pesanan akhir pekan.',
                'code' => 'WEEKEND25',
                'type' => 'percentage',
                'value' => 25,
                'minimum_purchase' => 60000,
                'maximum_discount' => 20000,
            ],
            [
                'name' => 'Paket Hemat',
                'description' => 'Potongan langsung Rp15.000.',
                'code' => 'PAKET15',
                'type' => 'fixed',
                'value' => 15000,
                'minimum_purchase' => 75000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Makan Enak',
                'description' => 'Diskon 12% untuk setiap pesanan.',
                'code' => 'ENAK12',
                'type' => 'percentage',
                'value' => 12,
                'minimum_purchase' => 35000,
                'maximum_discount' => 12000,
            ],
            [
                'name' => 'Super Hemat',
                'description' => 'Potongan Rp20.000 untuk pesanan besar.',
                'code' => 'SUPER20',
                'type' => 'fixed',
                'value' => 20000,
                'minimum_purchase' => 100000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Happy Meal',
                'description' => 'Diskon 15% untuk pesananmu.',
                'code' => 'HAPPY15',
                'type' => 'percentage',
                'value' => 15,
                'minimum_purchase' => 50000,
                'maximum_discount' => 15000,
            ],
            [
                'name' => 'Jajan Hemat',
                'description' => 'Potongan langsung Rp7.000.',
                'code' => 'JAJAN7',
                'type' => 'fixed',
                'value' => 7000,
                'minimum_purchase' => 30000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'MEALORA Special',
                'description' => 'Diskon 30% dengan potongan maksimal Rp25.000.',
                'code' => 'SPECIAL30',
                'type' => 'percentage',
                'value' => 30,
                'minimum_purchase' => 80000,
                'maximum_discount' => 25000,
            ],
            [
                'name' => 'Daily Treat',
                'description' => 'Diskon 10% untuk menu harian.',
                'code' => 'DAILY10',
                'type' => 'percentage',
                'value' => 10,
                'minimum_purchase' => 20000,
                'maximum_discount' => 8000,
            ],
            [
                'name' => 'Makan Bareng',
                'description' => 'Potongan Rp25.000 untuk pesanan ramai.',
                'code' => 'BARENG25',
                'type' => 'fixed',
                'value' => 25000,
                'minimum_purchase' => 125000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Promo Ceria',
                'description' => 'Diskon 18% untuk pesanan pilihan.',
                'code' => 'CERIA18',
                'type' => 'percentage',
                'value' => 18,
                'minimum_purchase' => 50000,
                'maximum_discount' => 18000,
            ],
            [
                'name' => 'Lunch Deal',
                'description' => 'Potongan Rp8.000 untuk makan siang.',
                'code' => 'LUNCH8',
                'type' => 'fixed',
                'value' => 8000,
                'minimum_purchase' => 35000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Big Order',
                'description' => 'Diskon 20% untuk pesanan besar.',
                'code' => 'BIGORDER20',
                'type' => 'percentage',
                'value' => 20,
                'minimum_purchase' => 100000,
                'maximum_discount' => 30000,
            ],
            [
                'name' => 'Teman MEALORA',
                'description' => 'Potongan langsung Rp12.000.',
                'code' => 'TEMAN12',
                'type' => 'fixed',
                'value' => 12000,
                'minimum_purchase' => 50000,
                'maximum_discount' => null,
            ],
            [
                'name' => 'Best Deal',
                'description' => 'Diskon 25% maksimal Rp30.000.',
                'code' => 'BESTDEAL25',
                'type' => 'percentage',
                'value' => 25,
                'minimum_purchase' => 100000,
                'maximum_discount' => 30000,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::updateOrCreate(
                ['code' => $promo['code']],
                array_merge($promo, [
                    'start_date' => null,
                    'end_date' => now()->addYear(),
                    'usage_limit' => null,
                    'usage_count' => 0,
                    'is_active' => true,
                ])
            );
        }
    }
}