<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up(): void
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();

            // Pemilik toko
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Identitas toko
            $table->string('store_name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Foto toko
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();

            // Informasi kontak
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();

            // Status verifikasi merchant
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
