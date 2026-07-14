<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CLUSTERS
        Schema::create('clusters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // DIVISIONS
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cluster_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Add division_id to users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('division_id')->nullable()->constrained()->onDelete('set null');
        });

        // NEWS
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // PATIENT COUNTS (kunjungan harian)
        Schema::create('patient_counts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->integer('count');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['division_id', 'date']);
        });

        // SPM TARGETS (target dari pemerintah - fixed)
        Schema::create('spm_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->onDelete('cascade');
            $table->integer('year');
            $table->integer('monthly_target');
            $table->integer('yearly_target');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['division_id', 'year']);
        });

        // SPM REPORTS (laporan bulanan)
        Schema::create('spm_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('year');
            $table->integer('month');
            $table->integer('total_patients');
            $table->boolean('is_verified')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['division_id', 'year', 'month']);
        });

        // FILE FOLDERS
        Schema::create('file_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('file_folders')->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
        });

        // FILES
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->onDelete('cascade');
            $table->foreignId('folder_id')->nullable()->constrained('file_folders')->onDelete('set null');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('original_name');
            $table->string('stored_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->bigInteger('file_size');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ONLINE REGISTRATIONS
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('nik', 16);
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->date('visit_date');
            $table->string('service_type');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
        Schema::dropIfExists('file_folders');
        Schema::dropIfExists('spm_reports');
        Schema::dropIfExists('spm_targets');
        Schema::dropIfExists('patient_counts');
        Schema::dropIfExists('news');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['division_id']);
            $table->dropColumn('division_id');
        });
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('clusters');
        Schema::dropIfExists('registrations');
    }
};
