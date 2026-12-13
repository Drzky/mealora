
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi pesanan
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Identitas pembayaran
            $table->string('payment_number')->unique();
            $table->string('payment_method');
            $table->string('payment_type')->default('gateway');

            // Informasi nominal
            $table->decimal('amount', 12, 2);

            // Informasi gateway
            $table->string('gateway_name')->nullable();
            $table->string('gateway_reference')->nullable();
            $table->text('payment_url')->nullable();

            // Bukti pembayaran manual
            $table->string('proof_image')->nullable();

            // Status pembayaran
            $table->string('status')->default('pending');

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();

            $table->json('gateway_response')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
