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
        Schema::table('antreans', function (Blueprint $table) {
            $table->timestamp('checkin_at')->nullable()->after('dipanggil_at');
        });

        DB::table('antreans')
            ->where('sumber', 'loket')
            ->whereNull('checkin_at')
            ->update(['checkin_at' => DB::raw('created_at')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('antreans', function (Blueprint $table) {
            $table->dropColumn('checkin_at');
        });
    }
};
