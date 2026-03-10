<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create offer_letters table.
 */
class CreateOfferLettersTable extends Migration
{
    public function up(): void
    {
        Schema::create('offer_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->onDelete('cascade');
            $table->foreignId('position_id')->constrained()->onDelete('cascade');
            $table->decimal('salary', 12, 2);
            $table->date('start_date');
            $table->string('status', 50)->default('draft'); // draft, sent, accepted, rejected
            $table->dateTime('sent_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['applicant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_letters');
    }
}
