<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('inspection_number')->unique(); // INSP-2026-0001
            $table->string('inspection_type')->default('site_verification'); // site_verification, pre_construction, reinstatement, annual_compliance
            $table->dateTime('scheduled_at');
            $table->foreignId('inspector_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('scheduled'); // scheduled, in_progress, completed, cancelled, rescheduled
            
            // Site details
            $table->string('location_address')->nullable();
            $table->string('site_contact_name')->nullable();
            $table->string('site_contact_phone')->nullable();
            $table->decimal('actual_latitude', 10, 7)->nullable();
            $table->decimal('actual_longitude', 10, 7)->nullable();

            // Findings & outcomes
            $table->text('findings_summary')->nullable();
            $table->string('recommendation')->nullable(); // approve, approve_with_conditions, remediation_required, reject
            $table->json('checklist_results')->nullable();
            $table->json('evidence_photos')->nullable();
            $table->string('report_file_path')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('security_clearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('clearance_reference')->unique(); // SC-2026-0001
            $table->string('external_agency'); // Department of State Services, Nigeria Police Force, NSCDC, etc.
            $table->string('agency_tracking_reference')->nullable();
            $table->foreignId('liaison_user_id')->constrained('users');
            $table->dateTime('requested_at');
            $table->string('status')->default('pending'); // pending, cleared, flagged, rejected
            $table->date('outcome_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('clearance_doc_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('security_clearances');
        Schema::dropIfExists('inspections');
    }
};
