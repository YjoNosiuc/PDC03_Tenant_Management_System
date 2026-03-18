<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->decimal('amount_paid', 10, 2);
            $table->date('payment_date');
            $table->date('due_date');                        // basis for late status
            $table->string('reference_number')->nullable(); // OR number / receipt ref
            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
                'gcash',
                'maya',
                'check',
            ]);
            $table->enum('status', ['paid', 'pending', 'late'])
                  ->default('pending');
            $table->string('proof_of_payment')->nullable(); // stored file path
            $table->text('remarks')->nullable();
            $table->timestamps();
            // No softDeletes — financial records should never be deleted.
            // Use status or remarks to handle corrections instead.

            $table->index('lease_id');
            $table->index('status');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
