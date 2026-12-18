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
        Schema::table('crop_activities', function (Blueprint $table) {
            if (! Schema::hasColumn('crop_activities', 'wadah_kocor')) {
                $table->unsignedSmallInteger('wadah_kocor')->nullable()->after('metode_aplikasi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crop_activities', function (Blueprint $table) {
            if (Schema::hasColumn('crop_activities', 'wadah_kocor')) {
                $table->dropColumn('wadah_kocor');
            }
        });
    }
};
