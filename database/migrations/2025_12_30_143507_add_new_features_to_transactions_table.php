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
        Schema::table('transactions', function (Blueprint $table) {
            // 1. Tanggal Selesai (Biar bisa hitung durasi harian)
            $table->date('end_date')->nullable()->after('duration'); 
            
            // 2. Bukti Bayar (Simpan nama file gambar)
            $table->string('payment_proof')->nullable()->after('total_amount');

            // 3. Tipe Bayar (Lunas atau DP)
            $table->enum('payment_type', ['FULL', 'DP'])->default('FULL')->after('payment_proof');

            // 4. Sisa Tagihan (Kalau DP, sisanya berapa)
            $table->integer('remaining_amount')->default(0)->after('payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['end_date', 'payment_proof', 'payment_type', 'remaining_amount']);
        });
    }
};