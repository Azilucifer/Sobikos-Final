<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bonuses', function (Blueprint $table) {
            if (! Schema::hasColumn('bonuses', 'icon')) {
                $table->string('icon', 50)->nullable()->default('sparkles')->after('name');
            }
            $table->string('image')->nullable()->change();
        });

        // Promosikan akun utama menjadi admin sistem
        DB::table('users')
            ->where('email', 'admin@sobikos.com')
            ->update(['role' => 'admin']);

        // Petakan ikon SVG semantik untuk data fasilitas yang sudah ada
        $bonuses = DB::table('bonuses')->select('id', 'name', 'image')->get();
        foreach ($bonuses as $bonus) {
            $lower = strtolower($bonus->name);
            $icon = match (true) {
                str_contains($lower, 'wifi') || str_contains($lower, 'internet') => 'wifi',
                str_contains($lower, 'ac') || str_contains($lower, 'pendingin') => 'ac',
                str_contains($lower, 'mandi') || str_contains($lower, 'toilet') || str_contains($lower, 'water heater') => 'bath',
                str_contains($lower, 'kasur') || str_contains($lower, 'bed') => 'bed',
                str_contains($lower, 'lemari') || str_contains($lower, 'pakaian') => 'wardrobe',
                str_contains($lower, 'parkir') || str_contains($lower, 'motor') || str_contains($lower, 'mobil') => 'parking',
                str_contains($lower, 'dapur') || str_contains($lower, 'masak') || str_contains($lower, 'kulkas') => 'kitchen',
                str_contains($lower, 'laundry') || str_contains($lower, 'cuci') => 'laundry',
                str_contains($lower, 'cctv') || str_contains($lower, 'keamanan') || str_contains($lower, 'akses 24') => 'security',
                str_contains($lower, 'meja') || str_contains($lower, 'kerja') || str_contains($lower, 'belajar') => 'desk',
                str_contains($lower, 'listrik') || str_contains($lower, 'token') => 'electricity',
                str_contains($lower, 'air') || str_contains($lower, 'pdam') => 'water',
                default => 'sparkles',
            };

            $updates = ['icon' => $icon];
            if ($bonus->image === 'bonuses/default_bonus.jpg') {
                $updates['image'] = null;
            }

            DB::table('bonuses')->where('id', $bonus->id)->update($updates);
        }
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'admin@sobikos.com')
            ->update(['role' => 'owner']);

        Schema::table('bonuses', function (Blueprint $table) {
            if (Schema::hasColumn('bonuses', 'icon')) {
                $table->dropColumn('icon');
            }
        });
    }
};
