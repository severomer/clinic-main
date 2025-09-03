<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->foreignId('vet_id')->nullable()->after('id')->constrained('users');
        });

        // Assign existing inventory items to the first vet
        $firstVet = User::where('role', 'vet')->first();
        if ($firstVet) {
            DB::table('inventories')->whereNull('vet_id')->update(['vet_id' => $firstVet->id]);
        }

        // Make the column required
        Schema::table('inventories', function (Blueprint $table) {
            $table->foreignId('vet_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropForeign(['vet_id']);
            $table->dropColumn('vet_id');
        });
    }
};
