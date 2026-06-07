<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_shifts', function (Blueprint $table) {
            $table->id();

            // Kasir yang membuka shift
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Waktu buka & tutup
            $table->timestamp('opened_at')->useCurrent();
            $table->timestamp('closed_at')->nullable();

            // Saldo Awal
            $table->decimal('opening_balance', 15, 2)->default(0);

            // Saldo Sistem (dihitung otomatis dari transaksi)
            $table->decimal('expected_balance', 15, 2)->default(0);

            // Saldo Aktual (yang dihitung kasir saat tutup kasir)
            $table->decimal('closing_balance', 15, 2)->nullable();

            // Selisih (otomatis dihitung)
            $table->decimal('difference', 15, 2)->default(0);

            // Status
            $table->enum('status', ['open', 'closed'])->default('open');

            // Keterangan
            $table->text('note')->nullable();

            $table->timestamps();

            // Index untuk laporan harian
            $table->index(['user_id', 'opened_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_shifts');
    }
};
