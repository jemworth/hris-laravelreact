<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create employees table.
 */
class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id', 50)->unique()->comment('Unique employee ID/code');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('suffix', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('civil_status', 50)->nullable();
            $table->string('nationality', 50)->default('Filipino');
            $table->string('sss_number', 20)->nullable();
            $table->string('philhealth_number', 20)->nullable();
            $table->string('pagibig_number', 20)->nullable();
            $table->string('tin', 20)->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employment_type', 50)->nullable(); // Regular, Contractual, Job Order, etc.
            $table->date('date_hired')->nullable();
            $table->date('date_regularized')->nullable();
            $table->date('date_separated')->nullable();
            $table->decimal('monthly_salary', 12, 2)->default(0);
            $table->decimal('daily_rate', 12, 2)->nullable();
            $table->integer('working_days_per_month')->default(22);
            $table->time('regular_start_time')->nullable();
            $table->time('regular_end_time')->nullable();
            $table->string('employment_status', 50)->default('Active'); // Active, Inactive, Terminated, Resigned
            $table->string('pin', 20)->nullable()->comment('Time clock PIN');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->comment('Link to user account for self-service');
            $table->string('photo_path', 255)->nullable();
            $table->text('emergency_contact')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
}
