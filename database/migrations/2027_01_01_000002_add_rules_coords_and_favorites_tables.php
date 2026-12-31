<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boarding_houses', function (Blueprint $table) {
            $table->text('house_rules')->nullable()->after('description');
            $table->text('additional_fees')->nullable()->after('house_rules');
            $table->decimal('latitude', 10, 7)->nullable()->after('address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('boarding_house_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'boarding_house_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');

        Schema::table('boarding_houses', function (Blueprint $table) {
            $table->dropColumn(['house_rules', 'additional_fees', 'latitude', 'longitude']);
        });
    }
};
