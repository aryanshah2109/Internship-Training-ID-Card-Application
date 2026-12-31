<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 30)->nullable()->unique();
            $table->enum('role', ['student', 'admin'])->default('student');
            $table->boolean('must_change_password')->default(false);
        });

        Schema::create('branches', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->foreignId('user_id')->primary()->constrained()->cascadeOnDelete();
            $table->string('enrollment_no', 20)->unique();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('admission_year');
            $table->unsignedSmallInteger('course_end_year');
            $table->date('date_of_birth');
            $table->enum('blood_group', [
                'A+',
                'A-',
                'B+',
                'B-',
                'AB+',
                'AB-',
                'O+',
                'O-',
            ]);
            $table->string('contact_no', 20);
            $table->text('address');
            $table->timestamps();
        });

        Schema::create('id_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students', 'user_id')->cascadeOnDelete();
            $table->enum('request_type', ['new', 'modification']);
            $table->string('full_name');
            $table->date('date_of_birth');
            $table->string('blood_group', 3);
            $table->string('contact_no', 20);
            $table->string('email');
            $table->text('address');
            $table->json('requested_fields')->nullable();
            $table->enum('status', [
                'submitted',
                'under_review',
                'approved',
                'rejected',
            ])->default('submitted');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['student_id', 'status']);
        });

        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained('id_requests')->cascadeOnDelete();
            $table->enum('document_type', [
                'photograph',
                'signature',
                'admission_letter',
                'address_proof',
                'change_proof',
            ]);
            $table->string('file_name');
            $table->string('file_path');
            $table->timestamps();
            $table->index(['request_id', 'document_type']);
        });

        Schema::create('id_cards', function (Blueprint $table): void {
            $table->id();
            $table->string('card_no')->unique();
            $table->unsignedSmallInteger('version')->default(1);
            $table->foreignId('student_id')->constrained('students', 'user_id')->cascadeOnDelete();
            $table->foreignId('request_id')
                ->unique()
                ->constrained('id_requests')
                ->restrictOnDelete();
            $table->string('full_name');
            $table->date('date_of_birth');
            $table->string('blood_group', 3);
            $table->string('contact_no', 20);
            $table->string('email');
            $table->text('address');
            $table->foreignId('photo_document_id')->constrained('documents')->restrictOnDelete();
            $table->foreignId('signature_document_id')
                ->constrained('documents')
                ->restrictOnDelete();
            $table->enum('status', ['active', 'superseded'])->default('active');
            $table->timestamp('issued_at');
            $table->timestamps();
            $table->unique(['student_id', 'version']);
            $table->index(['student_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('id_cards');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('id_requests');
        Schema::dropIfExists('students');
        Schema::dropIfExists('branches');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['username']);
            $table->dropColumn([
                'username',
                'role',
                'must_change_password',
            ]);
        });
    }
};
