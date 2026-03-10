<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add approver_level to employee_leaves table.
 * 1=supervisor, 2=hr, 3=admin
 */
class AddApproverLevelToEmployeeLeavesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employee_leaves', function (Blueprint $table) {
            $table->tinyInteger('approver_level')->nullable()->after('approval_remarks')->comment('1=supervisor, 2=hr, 3=admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_leaves', function (Blueprint $table) {
            $table->dropColumn('approver_level');
        });
    }
}
