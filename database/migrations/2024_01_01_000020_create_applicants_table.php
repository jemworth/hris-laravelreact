<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create applicants table (Recruitment/ATS).
 */
class CreateApplicantsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained()->onDelete('cascade');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('email', 150);
            $table->string('phone', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('resume_path', 255)->nullable();
            $table->string('status', 50)->default('New'); // New, Screening, Interview, Offered, Hired, Rejected
            $table->date('applied_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['job_posting_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
}
