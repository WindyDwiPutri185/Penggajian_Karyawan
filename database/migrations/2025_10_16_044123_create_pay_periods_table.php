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
        Schema::create('pay_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: 'Bulanan', 'Dua Mingguan', 'Periode Mei 2025'
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
            $table->softDeletes(); // Untuk fitur Soft Delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pay_periods');
    }
};
