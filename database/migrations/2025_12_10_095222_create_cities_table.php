<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Hanya butuh Nama
            $table->string('slug'); // Kita pertahankan slug untuk URL SEO friendly (opsional, tapi disarankan)
            // HAPUS kolom 'image' dari sini
            $table->timestamps();
            $table->softDeletes(); // Opsional jika pakai soft deletes
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};