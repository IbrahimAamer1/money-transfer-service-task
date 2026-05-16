<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained('transfers')->restrictOnDelete(); // Parent transfer
            $table->foreignId('account_id')->constrained('accounts')->restrictOnDelete();   // Which account this entry belongs to
            $table->enum('type', ['debit', 'credit']);                                      // debit = money out, credit = money in
            $table->decimal('amount', 18, 2);                                               // Always positive — direction set by type
            $table->decimal('balance_after', 18, 2);                                        // Snapshot: balance immediately after this entry
            $table->timestamp('created_at')->useCurrent();                                  // Immutable — no updated_at (ledger entries never change)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
