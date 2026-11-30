<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('rc_number')->nullable()->unique(); // Corporate Affairs Commission reg number
            $table->string('tin')->nullable(); // Tax Identification Number
            $table->string('org_type')->default('telecom'); // telecom, power, construction, logistics, general
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('registered_address')->nullable();
            $table->string('lga')->nullable(); // Plateau State LGA
            $table->string('state')->default('Plateau State');
            $table->string('country')->default('Nigeria');
            $table->string('status')->default('active'); // pending, active, suspended, flagged
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('organisation_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organisation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('member'); // owner, admin, member
            $table->boolean('is_primary_contact')->default(false);
            $table->timestamps();
            $table->unique(['organisation_id', 'user_id']);
        });

        Schema::create('organisation_kyc_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organisation_id')->constrained()->cascadeOnDelete();
            $table->string('document_type'); // cac_certificate, form_co7, tax_clearance, letter_of_authority, etc.
            $table->string('title');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisation_kyc_documents');
        Schema::dropIfExists('organisation_users');
        Schema::dropIfExists('organisations');
    }
};
