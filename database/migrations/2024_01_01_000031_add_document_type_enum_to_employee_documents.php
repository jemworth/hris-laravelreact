<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Add document_type enum constraint to employee_documents.
 */
class AddDocumentTypeEnumToEmployeeDocuments extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE employee_documents MODIFY type ENUM('Contract','ID','Certification','Training','Other') NOT NULL DEFAULT 'Other'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE employee_documents MODIFY type VARCHAR(50) NOT NULL');
        }
    }
}
