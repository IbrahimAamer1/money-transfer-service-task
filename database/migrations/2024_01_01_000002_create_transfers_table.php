<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->uuid('reference')->unique();                                              // External-facing ID — never expose sequential IDs
            $table->string('idempotency_key', 64)->unique();                                 // Prevents duplicate transfers on retry/double-click
            $table->foreignId('from_account_id')->constrained('accounts')->restrictOnDelete(); // Source account — restrict delete to preserve history
            $table->foreignId('to_account_id')->constrained('accounts')->restrictOnDelete();   // Destination account
            $table->decimal('amount', 18, 2);                                                // Always positive
            $table->char('currency', 3);                                                     // Must match both accounts' currency
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending'); // Transfer lifecycle
            $table->string('failure_reason')->nullable();                                    // Populated only when status = failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
