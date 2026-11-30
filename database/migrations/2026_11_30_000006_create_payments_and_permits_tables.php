<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('assessment_number')->unique(); // PIPRA-INV-2026-0001
            $table->decimal('subtotal', 14, 2)->default(0.00);
            $table->decimal('penalties', 14, 2)->default(0.00);
            $table->decimal('waivers', 14, 2)->default(0.00);
            $table->decimal('total_amount', 14, 2)->default(0.00);
            $table->string('status')->default('assessed'); // assessed, partially_paid, paid, cancelled, revised
            $table->date('due_date')->nullable();
            $table->foreignId('assessed_by_user_id')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('fee_assessment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_item_id')->nullable()->constrained('fee_items')->nullOnDelete();
            $table->string('name');
            $table->string('fee_type'); // fixed, linear, spot, penalty, inspection
            $table->decimal('unit_rate', 14, 2);
            $table->decimal('quantity', 12, 2)->default(1.00);
            $table->decimal('total_amount', 14, 2);
            $table->string('beneficiary_agency')->default('PIPRA'); // PIPRA, Local Government, etc.
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('payment_reference')->unique(); // PIPRA-PAY-2026-0001
            $table->string('transaction_reference')->nullable()->index(); // Bank/Gateway RRR or session ID
            $table->string('payment_channel')->default('bank_transfer'); // bank_transfer, remita, card, direct_debit
            $table->decimal('amount', 14, 2);
            $table->string('currency')->default('NGN');
            $table->string('status')->default('pending'); // pending, verified, rejected, refunded
            $table->string('payer_name')->nullable();
            $table->string('payer_email')->nullable();
            $table->string('proof_file_path')->nullable(); // Uploaded bank teller / receipt
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('reconciliation_notes')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamps();
        });

        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->string('permit_number')->unique(); // PIPRA/PERM/2026/0001
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organisation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->string('status')->default('active'); // active, expired, suspended, revoked, renewed
            $table->foreignId('issued_by_user_id')->constrained('users');
            $table->string('verification_token', 64)->unique();
            $table->string('verification_url');
            $table->string('permit_pdf_path')->nullable();
            $table->json('conditions')->nullable();
            $table->json('assets_covered')->nullable();
            $table->integer('renewal_count')->default(0);
            $table->date('last_renewed_at')->nullable();
            $table->text('suspension_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('compliance_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique(); // PIPRA-ENF-2026-0001
            $table->foreignId('permit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('organisation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('infrastructure_type');
            $table->string('location_address');
            $table->string('lga')->nullable();
            $table->string('violation_type'); // unpermitted_erection, unapproved_excavation, reinstatement_failure, expired_permit
            $table->string('status')->default('open'); // open, investigating, notice_issued, dismantling_ordered, resolved, closed
            $table->foreignId('opened_by_user_id')->constrained('users');
            $table->text('findings')->nullable();
            $table->text('actions_taken')->nullable();
            $table->decimal('penalty_amount', 14, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_cases');
        Schema::dropIfExists('permits');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('fee_assessment_items');
        Schema::dropIfExists('fee_assessments');
    }
};
