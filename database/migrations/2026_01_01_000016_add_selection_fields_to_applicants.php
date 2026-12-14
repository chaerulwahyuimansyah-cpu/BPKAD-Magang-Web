<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('admin_note');
            $table->text('revision_note')->nullable()->after('rejection_reason');
            $table->foreignId('status_changed_by')->nullable()->after('revision_note')
                ->constrained('admins')->nullOnDelete();
            $table->timestamp('status_changed_at')->nullable()->after('status_changed_by');
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE applicants MODIFY status ENUM('MENUNGGU', 'DITERIMA', 'DITOLAK', 'SELESAI', 'PERLU_PERBAIKAN') NOT NULL DEFAULT 'MENUNGGU'");
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE applicants MODIFY status ENUM('MENUNGGU', 'DITERIMA', 'DITOLAK', 'SELESAI') NOT NULL DEFAULT 'MENUNGGU'");
        }

        Schema::table('applicants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('status_changed_by');
            $table->dropColumn(['rejection_reason', 'revision_note', 'status_changed_at']);
        });
    }
};
