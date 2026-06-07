<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pos_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('value');
            $table->string('type')->default('number');
            $table->timestamps();
        });

        DB::table('pos_settings')->insert([
            ['key' => 'point_reward_percent', 'label' => 'Persentase Poin Reward', 'value' => '10', 'type' => 'number', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'point_value', 'label' => 'Nilai Rupiah per 1 Poin', 'value' => '100', 'type' => 'number', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_settings');
    }
};
