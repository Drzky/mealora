
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel sudah ada, jadi jangan membuat ulang.
        if (Schema::hasTable('eco_point_transactions')) {
            return;
        }

        Schema::create('eco_point_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('order_id')
                ->nullable()
                ->constrained('orders')
                ->nullOnDelete();

            $table->unsignedInteger('points');

            $table->string('type', 255)->default('earned');

            $table->string('description', 255)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        // Jangan menghapus tabel yang sudah ada sebelumnya.
        // Migration ini hanya mencatat keberadaan tabel.
    }
};
