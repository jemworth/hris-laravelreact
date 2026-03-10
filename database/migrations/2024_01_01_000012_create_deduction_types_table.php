<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create deduction types table.
 */
class CreateDeductionTypesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('deduction_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20)->nullable();
            $table->enum('type', ['Fixed', 'Percentage', 'Loan'])->default('Fixed');
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('is_government')->default(false)->comment('SSS, PhilHealth, Pag-IBIG, Tax');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deduction_types');
    }
}
