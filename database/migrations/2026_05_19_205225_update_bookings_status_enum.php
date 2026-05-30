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
        // SQLite doesn't support ENUM or MODIFY COLUMN
        // Just update any existing 'confirmed' status to 'approved'
        DB::table('bookings')
            ->where('status', 'confirmed')
            ->update(['status' => 'approved']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Update 'approved' back to 'confirmed'
        DB::table('bookings')
            ->where('status', 'approved')
            ->update(['status' => 'confirmed']);
    }
};
