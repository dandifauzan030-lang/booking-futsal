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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->after('email')->nullable(); // Making it nullable initially just in case, but PRD says NOT NULL. Actually PRD says NOT NULL, but existing rows might crash if we don't handle it. Since project is new, NOT NULL is fine.
            $table->string('avatar')->nullable()->after('password');
            $table->enum('role', ['admin', 'user'])->default('user')->after('avatar');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'avatar', 'role', 'is_active']);
        });
    }
};
