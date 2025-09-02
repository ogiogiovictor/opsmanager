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
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); // big integer primary key (PostgreSQL default in Laravel)

            // Identifiers
            //$table->string('customer_id')->nullable()->index();
            $table->string('account_number')->nullable();
            $table->string('meter_number')->nullable();

            // Types
            $table->string('customer_type'); // Prepaid | Postpaid
            $table->string('account_type')->nullable();

            // Names and contact
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // Address
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('lga')->nullable();

            // Coordinates
            $table->decimal('lng', 10, 7)->nullable();
            $table->decimal('lat', 10, 7)->nullable();

            // Foreign keys (nullable until support tables are provided)
            $table->unsignedBigInteger('dt_id')->nullable()->index();
            $table->unsignedBigInteger('tariff_id')->nullable()->index();

            $table->timestamps();

            // Indexes
            $table->index(['customer_type']);
            $table->index(['account_number']);
            $table->index(['meter_number']);
            $table->unique(['account_number', 'meter_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

