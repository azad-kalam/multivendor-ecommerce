
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('transaction_code')
                ->nullable()
                ->unique();

            $table->string('payment_method', 30);

            $table->string('payment_status', 30)
                ->default('unpaid');

            $table->decimal('payment_amount', 12, 2)
                ->default(0);

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index('payment_status');
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
