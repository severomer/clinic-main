<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->nullable()->after('gender');
            $table->text('allergies')->nullable()->after('medical_history');
            $table->text('chronic_conditions')->nullable()->after('allergies');
            $table->text('current_medications')->nullable()->after('chronic_conditions');
            $table->date('last_checkup_date')->nullable()->after('current_medications');
        });
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn([
                'weight',
                'allergies',
                'chronic_conditions',
                'current_medications',
                'last_checkup_date'
            ]);
        });
    }
}; 