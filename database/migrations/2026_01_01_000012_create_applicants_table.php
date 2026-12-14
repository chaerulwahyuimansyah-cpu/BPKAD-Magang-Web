<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 40)->unique();
            $table->foreignId('internship_period_id')
                ->constrained('internship_periods')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('full_name');
            $table->string('identity_number', 50);
            $table->string('institution');
            $table->string('major');
            $table->string('email');
            $table->string('whatsapp', 30);
            $table->text('address');
            $table->text('motivation');
            $table->string('document_path')->nullable();
            $table->enum('status', ['MENUNGGU', 'DITERIMA', 'DITOLAK', 'SELESAI'])->default('MENUNGGU');
            $table->text('admin_note')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('document_verified_at')->nullable();
            $table->foreignId('document_verified_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();

            $table->unique(['internship_period_id', 'email'], 'applicant_period_email_unique');
            $table->index(['internship_period_id', 'status'], 'applicant_period_status_idx');
            $table->index('status');
            $table->index('email');
            $table->index('identity_number');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
