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
        $hasId = Schema::hasColumn('villages', 'id');

        if (!Schema::hasColumn('villages', 'code')) {
            Schema::table('villages', function (Blueprint $table) use ($hasId) {
                $column = $table->string('code', 15)->nullable();
                if ($hasId) {
                    $column->after('id');
                } elseif (Schema::hasColumn('villages', 'id_village')) {
                    $column->after('id_village');
                }
            });
        }

        if ($hasId) {
            // Update official codes from emsifa/api-wilayah-indonesia for Kecamatan Mallusetasi (7310050)
            $codes = [
                1 => '7310050005', // Mallawa
                2 => '7310050004', // Palanro
                3 => '7310050008', // Bojo Baru
                4 => '7310050001', // Cilellang
                5 => '7310050003', // Nepo
                6 => '7310050007', // Bojo
                7 => '7310050006', // Kupa
                8 => '7310050002', // Manuba
            ];

            foreach ($codes as $id => $code) {
                DB::table('villages')->where('id', $id)->update(['code' => $code]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('villages', 'code')) {
            Schema::table('villages', function (Blueprint $table) {
                $table->dropColumn('code');
            });
        }
    }
};

