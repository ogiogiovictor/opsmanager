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
            $table->enum('level', ['HQ', 'Region', 'BusinessHub', 'ServiceCenter'])->nullable()->after('id');
            $table->string('role')->nullable()->after('level');
            $table->string('user_type')->nullable()->after('role');

            $table->string('first_name')->nullable()->after('name');
            $table->string('middle_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_name');

            $table->string('phone')->nullable()->after('email');
            $table->string('address')->nullable()->after('phone');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');

            $table->boolean('active_status')->default(true)->after('state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'level',
                'role',
                'user_type',
                'first_name',
                'middle_name',
                'last_name',
                'phone',
                'address',
                'city',
                'state',
                'active_status',
            ]);
        });
    }
};
