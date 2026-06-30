<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMultilevelApprovalToFundRequestsTable extends Migration
{
    public function up()
    {
        Schema::table('fund_requests', function (Blueprint $table) {

            // === MULTILEVEL APPROVAL ===
            $table->string('director_approval_status')->nullable()->after('status');
            // null = belum, approved = acc, rejected = tolak
            
            $table->unsignedBigInteger('director_approved_by')->nullable()->after('director_approval_status');
            $table->foreign('director_approved_by')->references('id')->on('users')->nullOnDelete();
            
            $table->timestamp('director_approved_at')->nullable()->after('director_approved_by');
            $table->text('director_notes')->nullable()->after('director_approved_at');

            // === FLAG DARI ADMIN ===
            $table->boolean('requires_director')->default(false)->after('director_notes');
            // otomatis true jika >500rb atau kategori upah
            
            $table->boolean('requires_proof')->default(false)->after('requires_director');
            // admin centang saat approve — mandor wajib upload nota
            
            $table->text('admin_note_to_field')->nullable()->after('requires_proof');
            // catatan admin untuk mandor

            // === BUKTI DARI MANDOR ===
            $table->string('proof_file')->nullable()->after('admin_note_to_field');
            $table->timestamp('proof_uploaded_at')->nullable()->after('proof_file');
            $table->text('proof_notes')->nullable()->after('proof_uploaded_at');
            // catatan mandor saat upload bukti

            // === FORM TTD UNTUK UPAH ===
            $table->string('salary_form_file')->nullable()->after('proof_notes');
            // file form TTD yang diupload admin untuk diprint mandor
            
            $table->timestamp('salary_form_uploaded_at')->nullable()->after('salary_form_file');

            // === TRACKING SELESAI ===
            $table->timestamp('completed_at')->nullable()->after('salary_form_uploaded_at');
            $table->unsignedBigInteger('completed_by')->nullable()->after('completed_at');
            $table->foreign('completed_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('fund_requests', function (Blueprint $table) {
            $table->dropForeign(['director_approved_by']);
            $table->dropForeign(['completed_by']);
            $table->dropColumn([
                'director_approval_status',
                'director_approved_by',
                'director_approved_at',
                'director_notes',
                'requires_director',
                'requires_proof',
                'admin_note_to_field',
                'proof_file',
                'proof_uploaded_at',
                'proof_notes',
                'salary_form_file',
                'salary_form_uploaded_at',
                'completed_at',
                'completed_by',
            ]);
        });
    }
}