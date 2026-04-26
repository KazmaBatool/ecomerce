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
        // Update any existing 'delivered' status to 'complete'
        DB::table('orders')
            ->where('status', 'delivered')
            ->update(['status' => 'complete']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'complete' back to 'delivered' if migration is rolled back
        DB::table('orders')
            ->where('status', 'complete')
            ->update(['status' => 'delivered']);
    }
};
