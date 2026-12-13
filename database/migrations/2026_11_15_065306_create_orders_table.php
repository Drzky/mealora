<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Identitas transaksi
            $table->string('order_number')->unique();

            // Relasi customer dan merchant
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('merchant_id')
                ->constrained('merchants')
                ->restrictOnDelete();

            // Informasi penerima
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('shipping_address');
            $table->text('customer_note')->nullable();

            // Rincian nominal transaksi
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);

            // Dasar pembagian pendapatan
            $table->decimal('commission_rate', 5, 2)->default(10.00);
            $table->decimal('commission_base_amount', 12, 2)->default(0);
            $table->decimal('commission_amount', 12, 2)->default(0);
            $table->decimal('merchant_amount', 12, 2)->default(0);

            // Total yang dibayarkan customer
            $table->decimal('total_amount', 12, 2)->default(0);

            // Status pesanan
            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['merchant_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};