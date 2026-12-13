
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel drivers.
     */
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();

            // Relasi dengan akun pengguna
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Informasi pribadi dan kendaraan
            $table->string('phone', 20)->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('vehicle_number', 30)->nullable();
            $table->string('photo')->nullable();

            // Status verifikasi Driver oleh Admin
            $table->string('status')->default('pending');
            $table->text('rejection_reason')->nullable();

            // Status ketersediaan Driver
            $table->boolean('is_available')->default(false);

            // Koordinat lokasi Driver
            $table->decimal('current_latitude', 10, 7)->nullable();
            $table->decimal('current_longitude', 10, 7)->nullable();

            // Kolom koordinat tambahan untuk kompatibilitas
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Waktu pembaruan lokasi
            $table->timestamp('last_location_at')->nullable();
            $table->timestamp('location_updated_at')->nullable();

            $table->timestamps();

            // Index untuk pencarian dan filter
            $table->index('status');
            $table->index('is_available');
        });
    }

    /**
     * Menghapus tabel drivers.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
