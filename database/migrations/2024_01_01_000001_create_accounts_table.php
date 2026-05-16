<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();                                                         // BIGINT UNSIGNED auto-increment PK
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();       // FK → users.id
            $table->string('account_number', 20)->unique();                       // Auto-generated e.g. ACC-00000001
            $table->char('currency', 3)->default('USD');                          // ISO 4217 currency code
            $table->decimal('balance', 18, 2)->default(0.00);                    // DECIMAL — never FLOAT for money
            $table->boolean('is_active')->default(true);                          // Soft-disable without deleting
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
