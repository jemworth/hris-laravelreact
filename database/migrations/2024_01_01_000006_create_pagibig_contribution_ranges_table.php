<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create Pag-IBIG contribution ranges table.
 */
class CreatePagibigContributionRangesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagibig_contribution_ranges', function (Blueprint $table) {
            $table->id();
            $table->decimal('salary_min', 12, 2);
            $table->decimal('salary_max', 12, 2);
            $table->decimal('employee_contribution', 12, 2);
            $table->decimal('employer_contribution', 12, 2);
            $table->decimal('total_contribution', 12, 2);
            $table->decimal('contribution_rate', 5, 2)->nullable()->comment('Percentage if applicable');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->timestamps();

            $table->index(['salary_min', 'salary_max']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagibig_contribution_ranges');
    }
}
