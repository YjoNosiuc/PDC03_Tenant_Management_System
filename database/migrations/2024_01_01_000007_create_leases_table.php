<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('unit_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('monthly_rent', 10, 2);
            $table->enum('status', ['active', 'completed', 'terminated'])
                  ->default('active');
            $table->softDeletes();
            $table->timestamps();

            $table->index('tenant_id');
            $table->index('unit_id');
            $table->index('status');
            $table->index('end_date'); // for expiring lease queries
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};
