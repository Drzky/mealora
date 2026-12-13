
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jika tabel belum ada, buat tabel baru.
        if (!Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->string('recipient_name')->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('label', 50)->default('Rumah');

                $table->text('address');
                $table->string('detail')->nullable();

                $table->string('district')->nullable();
                $table->string('city')->nullable();
                $table->string('province')->nullable();
                $table->string('postal_code', 10)->nullable();

                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();

                $table->boolean('is_default')->default(false);

                $table->timestamps();

                $table->index(['user_id', 'is_default']);
            });

            return;
        }

        // Jika tabel sudah ada, tambahkan hanya kolom yang belum tersedia.
        Schema::table('addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('addresses', 'recipient_name')) {
                $table->string('recipient_name')->nullable();
            }

            if (!Schema::hasColumn('addresses', 'phone')) {
                $table->string('phone', 20)->nullable();
            }

            if (!Schema::hasColumn('addresses', 'detail')) {
                $table->string('detail')->nullable();
            }

            if (!Schema::hasColumn('addresses', 'district')) {
                $table->string('district')->nullable();
            }

            if (!Schema::hasColumn('addresses', 'city')) {
                $table->string('city')->nullable();
            }

            if (!Schema::hasColumn('addresses', 'province')) {
                $table->string('province')->nullable();
            }

            if (!Schema::hasColumn('addresses', 'postal_code')) {
                $table->string('postal_code', 10)->nullable();
            }
        });
    }

    public function down(): void
    {
        // Tidak menghapus tabel karena tabel mungkin sudah digunakan
        // dan berisi data alamat sebelumnya.
    }
};
