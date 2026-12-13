
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Saldo poin customer
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('eco_points')
                ->default(0)
                ->after('role');
        });

        // Riwayat perolehan poin
        Schema::create('eco_point_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('order_id')
                ->nullable()
                ->unique()
                ->constrained('orders')
                ->nullOnDelete();

            $table->unsignedInteger('points');

            $table->string('type')->default('earned');

            $table->string('description')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eco_point_transactions');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('eco_points');
        });
    }
};
