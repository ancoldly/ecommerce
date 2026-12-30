<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds columns the application relies on. Each one is skipped if it already
 * exists, because some databases had them added by hand.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user');
            });
        }

        if (!Schema::hasColumn('users', 'room_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('room_id')->nullable();
            });
        }

        if (!Schema::hasColumn('messages', 'room_id')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->string('room_id')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Left in place: the columns may have existed before this migration.
    }
};
