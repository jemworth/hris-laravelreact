<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create applicant_interviews table.
 */
class CreateApplicantInterviewsTable extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
            $table->dateTime('scheduled_at');
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->string('status', 50)->default('scheduled'); // scheduled, completed, cancelled, no_show
            $table->timestamps();

            $table->index(['applicant_id', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicant_interviews');
    }
}
