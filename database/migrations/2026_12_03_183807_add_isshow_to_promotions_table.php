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
        Schema::table('promotions', function (Blueprint $table) {
            $table->enum('isshow', ['Y', 'N'])->default('N')->after('isactive');
        });

        // Preserve previous "active = shown on frontend" behavior for existing rows
        DB::table('promotions')->where('isactive', 'Y')->update(['isshow' => 'Y']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('isshow');
        });
    }
};
