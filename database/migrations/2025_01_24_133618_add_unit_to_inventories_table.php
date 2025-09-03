<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->string('unit')->nullable()->after('minimum_quantity');
        });

        // Set a default unit for existing records
        DB::table('inventories')->whereNull('unit')->update(['unit' => 'piece']);

        // Now make it required
        Schema::table('inventories', function (Blueprint $table) {
            $table->string('unit')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropColumn('unit');
        });
    }
};
