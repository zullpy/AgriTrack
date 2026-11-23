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
        Schema::table('crop_harvests', function (Blueprint $table) {
            $table->string('ongkos_panen')->nullable()->after('total_harga_kotor');
            $table->string('modal_benih')->nullable()->after('ongkos_panen');
            $table->string('biaya_obat')->nullable()->after('modal_benih');
        });

        Schema::table('crops', function (Blueprint $table) {
            $table->string('ongkos_panen')->nullable()->after('total_harga_kotor');
            $table->string('modal_benih')->nullable()->after('ongkos_panen');
            $table->string('biaya_obat')->nullable()->after('modal_benih');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crop_harvests', function (Blueprint $table) {
            $table->dropColumn(['ongkos_panen', 'modal_benih', 'biaya_obat']);
        });

        Schema::table('crops', function (Blueprint $table) {
            $table->dropColumn(['ongkos_panen', 'modal_benih', 'biaya_obat']);
        });
    }
};
