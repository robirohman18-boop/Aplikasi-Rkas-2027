<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->unique()->constrained()->cascadeOnDelete();
            $t->text('vision')->nullable();
            $t->text('mission')->nullable();
            $t->string('accreditation')->nullable();
            $t->string('ownership_status')->nullable();
            $t->text('letterhead')->nullable();
            $t->string('app_theme')->default('light');
            $t->timestamps();
        });

        Schema::create('school_employees', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->string('nip', 30)->nullable();
            $t->string('name');
            $t->string('position')->nullable();
            $t->string('employment_status')->nullable();
            $t->string('phone', 30)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
            $t->index(['school_id', 'name']);
        });

        Schema::create('fiscal_years', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('year');
            $t->string('name');
            $t->date('start_date');
            $t->date('end_date');
            $t->boolean('is_active')->default(false);
            $t->timestamps();
            $t->unique(['school_id', 'year']);
        });

        Schema::create('programs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->string('code', 30);
            $t->string('name');
            $t->text('description')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['school_id', 'code']);
        });

        Schema::create('activities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('program_id')->constrained()->cascadeOnDelete();
            $t->string('code', 30);
            $t->string('name');
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->text('target')->nullable();
            $t->text('indicator')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['school_id', 'code']);
        });

        Schema::create('sub_activities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $t->string('code', 30);
            $t->string('name');
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['school_id', 'code']);
        });

        // Struktur rekening dikonfigurasi per sekolah (bukan hardcode aturan resmi).
        Schema::create('budget_accounts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->string('code', 30);
            $t->string('name');
            $t->string('type')->default('belanja'); // belanja | penerimaan
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['school_id', 'code']);
        });

        Schema::create('funding_sources', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->string('code', 30);
            $t->string('name');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['school_id', 'code']);
        });

        Schema::create('vendors', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('npwp', 30)->nullable();
            $t->text('address')->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('bank_account')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        foreach (['vendors', 'funding_sources', 'budget_accounts', 'sub_activities', 'activities', 'programs', 'fiscal_years', 'school_employees', 'school_profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
