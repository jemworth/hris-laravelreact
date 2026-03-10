<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create holidays table.
 */
class CreateHolidaysTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->date('date');
            $table->enum('type', ['Regular', 'Special', 'Special Non-Working'])->default('Regular');
            $table->decimal('rate', 5, 2)->default(1)->comment('Holiday pay rate multiplier');
            $table->boolean('is_recurring')->default(false)->comment('Recurring yearly');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
}
