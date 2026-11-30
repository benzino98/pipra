<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique(); // PIPRA-APP-2026-0001
            $table->foreignId('organisation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // submitter user
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_version_id')->nullable()->constrained('fee_versions')->nullOnDelete();
            $table->integer('form_schema_version')->default(1);
            
            // Workflow state
            $table->string('status')->default('draft'); // draft, submitted, under_screening, deficiency_issued, technical_review, inspection_scheduled, security_clearance, fee_assessed, awaiting_payment, payment_verified, pending_approval, approved, rejected, withdrawn, permit_issued
            $table->string('current_stage')->default('Draft');
            $table->string('tracking_code', 32)->unique();

            // Project/site details
            $table->string('project_title');
            $table->string('lga')->nullable(); // Plateau State LGA
            $table->text('location_address')->nullable();
            $table->decimal('coordinates_lat', 10, 7)->nullable();
            $table->decimal('coordinates_lng', 10, 7)->nullable();
            $table->decimal('route_length_meters', 12, 2)->nullable();
            $table->integer('pole_count')->nullable();
            $table->integer('mast_count')->nullable();
            $table->json('form_data')->nullable(); // Answers to dynamic form fields

            // Financial summary
            $table->decimal('total_assessed_fee', 14, 2)->default(0.00);
            $table->decimal('total_paid_fee', 14, 2)->default(0.00);
            $table->string('payment_status')->default('unpaid'); // unpaid, partial, paid, waived

            // Operational routing & assignment
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('assigned_department')->nullable();

            // SLA tracking timestamps
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('screening_started_at')->nullable();
            $table->timestamp('completeness_confirmed_at')->nullable();
            $table->timestamp('technical_review_started_at')->nullable();
            $table->timestamp('inspection_pending_at')->nullable();
            $table->timestamp('security_clearance_pending_at')->nullable();
            $table->timestamp('waiting_for_applicant_at')->nullable();
            $table->timestamp('waiting_for_external_at')->nullable();
            $table->timestamp('fee_assessed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('decision_at')->nullable();
            $table->timestamp('permit_issued_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            // SLA pause mechanics
            $table->boolean('is_clock_paused')->default(false);
            $table->string('clock_paused_reason')->nullable();
            $table->timestamp('clock_paused_at')->nullable();
            $table->integer('elapsed_working_hours')->default(0);

            $table->text('decision_notes')->nullable();
            $table->foreignId('decided_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('application_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action_title');
            $table->text('notes')->nullable();
            $table->boolean('is_public_to_applicant')->default(true);
            $table->timestamps();
        });

        Schema::create('application_deficiencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('issued_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('deficiency_type')->default('incomplete_documents'); // incomplete_documents, technical_clarification, payment_query, etc.
            $table->string('title');
            $table->text('description');
            $table->text('required_action');
            $table->date('due_date')->nullable();
            $table->string('status')->default('open'); // open, responded, resolved, expired
            $table->text('applicant_response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('resolved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('application_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('message');
            $table->boolean('is_internal')->default(false); // true: staff only, false: shared with applicant
            $table->timestamps();
        });

        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('deficiency_id')->nullable()->constrained('application_deficiencies')->nullOnDelete();
            $table->string('document_type'); // engineering_drawing, kyc, route_map, environmental_clearance, etc.
            $table->string('title');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum')->nullable();
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('application_comments');
        Schema::dropIfExists('application_deficiencies');
        Schema::dropIfExists('application_status_histories');
        Schema::dropIfExists('applications');
    }
};
