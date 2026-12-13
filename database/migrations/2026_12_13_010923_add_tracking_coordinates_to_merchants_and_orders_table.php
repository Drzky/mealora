
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Koordinat lokasi Merchant.
        if (!Schema::hasColumn('merchants', 'latitude')) {
            Schema::table('merchants', function (Blueprint $table) {
                $table->decimal('latitude', 10, 7)->nullable();
            });
        }

        if (!Schema::hasColumn('merchants', 'longitude')) {
            Schema::table('merchants', function (Blueprint $table) {
                $table->decimal('longitude', 10, 7)->nullable();
            });
        }

        // Snapshot koordinat tujuan Customer pada setiap Order.
        if (!Schema::hasColumn('orders', 'customer_latitude')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('customer_latitude', 10, 7)->nullable();
            });
        }

        if (!Schema::hasColumn('orders', 'customer_longitude')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('customer_longitude', 10, 7)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'customer_latitude')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('customer_latitude');
            });
        }

        if (Schema::hasColumn('orders', 'customer_longitude')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('customer_longitude');
            });
        }

        if (Schema::hasColumn('merchants', 'latitude')) {
            Schema::table('merchants', function (Blueprint $table) {
                $table->dropColumn('latitude');
            });
        }

        if (Schema::hasColumn('merchants', 'longitude')) {
            Schema::table('merchants', function (Blueprint $table) {
                $table->dropColumn('longitude');
            });
        }
    }
};
