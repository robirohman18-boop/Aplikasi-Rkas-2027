<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_plans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('fiscal_year_id')->constrained()->cascadeOnDelete();
            $t->string('number')->nullable();
            $t->string('title');
            // draft, diajukan, pemeriksaan, ditolak, disetujui, disahkan
            $t->string('status', 20)->default('draft')->index();
            $t->decimal('total_amount', 18, 2)->default(0);
            $t->timestamp('approved_at')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('budget_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('budget_plan_id')->constrained()->cascadeOnDelete();
            $t->foreignId('program_id')->constrained();
            $t->foreignId('activity_id')->constrained();
            $t->foreignId('sub_activity_id')->nullable()->constrained();
            $t->foreignId('budget_account_id')->constrained();
            $t->foreignId('funding_source_id')->constrained();
            $t->string('description');
            $t->decimal('volume', 14, 2);
            $t->string('unit', 30);
            $t->decimal('unit_price', 18, 2);
            $t->decimal('amount', 18, 2); // = volume x unit_price (dihitung di model)
            $t->text('notes')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
            $t->index(['activity_id', 'is_active']);
        });

        Schema::create('budget_revisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('budget_plan_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('revision_no');
            $t->date('revision_date');
            $t->decimal('amount_before', 18, 2)->default(0);
            $t->decimal('amount_after', 18, 2)->default(0);
            $t->text('reason');
            $t->string('status', 20)->default('draft')->index();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['budget_plan_id', 'revision_no']);
        });

        Schema::create('budget_revision_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('budget_revision_id')->constrained()->cascadeOnDelete();
            $t->foreignId('budget_detail_id')->nullable()->constrained()->nullOnDelete();
            $t->string('change_type', 20); // tambah | ubah | hapus | geser
            $t->decimal('volume_before', 14, 2)->nullable();
            $t->decimal('volume_after', 14, 2)->nullable();
            $t->decimal('price_before', 18, 2)->nullable();
            $t->decimal('price_after', 18, 2)->nullable();
            $t->decimal('amount_before', 18, 2)->default(0);
            $t->decimal('amount_after', 18, 2)->default(0);
            $t->json('snapshot')->nullable();
            $t->timestamps();
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('fiscal_year_id')->constrained()->cascadeOnDelete();
            $t->foreignId('funding_source_id')->constrained();
            $t->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
            $t->string('number');
            $t->date('date')->index();
            $t->string('type', 20)->default('pengeluaran'); // pengeluaran | penerimaan
            $t->string('recipient')->nullable();
            $t->string('description');
            $t->decimal('subtotal', 18, 2)->default(0);
            $t->decimal('tax_amount', 18, 2)->default(0);
            $t->decimal('total', 18, 2)->default(0);
            $t->string('status', 20)->default('sah')->index(); // sah | batal
            $t->boolean('over_budget_approved')->default(false);
            $t->text('cancel_reason')->nullable();
            $t->timestamp('cancelled_at')->nullable();
            $t->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['school_id', 'number']);
        });

        Schema::create('transaction_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $t->foreignId('budget_detail_id')->constrained();
            $t->foreignId('activity_id')->constrained();
            $t->foreignId('budget_account_id')->constrained();
            $t->string('description');
            $t->decimal('volume', 14, 2);
            $t->decimal('unit_price', 18, 2);
            $t->decimal('amount', 18, 2);
            $t->timestamps();
            $t->index('activity_id');
        });

        Schema::create('transaction_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $t->string('file_name');
            $t->string('file_path');
            $t->string('mime_type', 100);
            $t->unsignedInteger('size');
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('approvals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->morphs('approvable');
            $t->string('step', 30); // perencana | bendahara | kepala_sekolah
            $t->string('from_status', 20)->nullable();
            $t->string('to_status', 20);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('message')->nullable();
            $t->string('type', 20)->default('info');
            $t->string('url')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->nullable()->index();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('event', 30);
            $t->nullableMorphs('auditable');
            $t->json('old_values')->nullable();
            $t->json('new_values')->nullable();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['audit_logs', 'notifications', 'approvals', 'transaction_documents', 'transaction_details', 'transactions', 'budget_revision_details', 'budget_revisions', 'budget_details', 'budget_plans'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
