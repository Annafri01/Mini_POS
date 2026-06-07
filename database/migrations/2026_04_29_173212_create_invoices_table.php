<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();         // INV-20260430-001
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_data_id')->nullable()->constrained('client_datas')->onDelete('set null');

            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('point_deduction', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->decimal('amount_received', 15, 2)->default(0);
            $table->decimal('change', 15, 2)->default(0);

            $table->enum('payment_method', ['cash', 'qris', 'transfer', 'others'])->default('cash');
            $table->text('note')->nullable();
            $table->timestamp('transaction_date')->useCurrent();
            $table->foreignId('cash_shift_id')
                ->nullable()
                ->constrained('cash_shifts')
                ->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
