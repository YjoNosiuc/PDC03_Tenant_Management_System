<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('unit_number');
            $table->enum('unit_type', [
                'Studio',
                '1BR',
                '2BR',
                '3BR',
                'Bedspace',
                'Commercial',
            ]);
            $table->decimal('rent_price', 10, 2);
            $table->enum('status', ['vacant', 'occupied'])->default('vacant');
            $table->softDeletes();
            $table->timestamps();

            // Same unit number cannot exist twice within one property
            $table->unique(['property_id', 'unit_number']);
            $table->index('status');
            $table->index('property_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
