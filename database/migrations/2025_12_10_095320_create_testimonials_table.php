<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            
            // --- INI YANG KEMARIN HILANG ---
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // <--- WAJIB DITAMBAH!
            // -------------------------------

            $table->foreignId('boarding_house_id')->constrained()->onDelete('cascade');
            $table->foreignId('transaction_id')->unique()->constrained()->onDelete('cascade'); // Unik biar 1 transaksi cuma bisa 1 review
            
            $table->integer('rating');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};