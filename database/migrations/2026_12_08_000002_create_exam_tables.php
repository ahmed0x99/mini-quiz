<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // MySQL DDL is not transactional; allow a failed first run to resume.
        $create = function (string $name, callable $definition): void {
            if (! Schema::hasTable($name)) {
                Schema::create($name, $definition);
            }
        };

        $create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('content')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $create('question_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->string('media_type');
            $table->string('disk')->default('local');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        $create('exam_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('duration_minutes')->default(5);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        $create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('normalized_student_name')->index();
            $table->string('session_token_hash', 64);
            $table->string('status')->default('in_progress')->index();
            $table->dateTime('started_at');
            $table->dateTime('original_expires_at');
            $table->dateTime('current_expires_at');
            $table->unsignedTinyInteger('extension_count')->default(0);
            $table->timestamp('final_expired_at')->nullable();
            $table->timestamp('submitted_at')->nullable()->index();
            $table->string('overall_result')->nullable();
            $table->timestamp('reset_at')->nullable();
            $table->foreignId('reset_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reset_reason')->nullable();
            $table->timestamps();
            $table->index(['normalized_student_name', 'status']);
        });

        $create('attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $table->foreignId('source_question_id')->nullable()->constrained('questions')->nullOnDelete();
            $table->text('question_text_snapshot')->nullable();
            $table->unsignedInteger('sort_order');
            $table->json('media_snapshot');
            $table->timestamps();
            $table->unique(['attempt_id', 'sort_order']);
        });

        $create('attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $table->foreignId('attempt_question_id')->constrained()->cascadeOnDelete();
            $table->string('answer');
            $table->dateTime('answered_at');
            $table->timestamps();
            $table->unique('attempt_question_id');
        });

        $create('attempt_question_reopens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $table->foreignId('attempt_question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opened_by_user_id')->constrained('users');
            $table->dateTime('opened_at');
            $table->foreignId('closed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('closed_at')->nullable();
            $table->string('status')->default('open');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->index(['attempt_id', 'status']);
        });

        $create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('attempt_question_reopens');
        Schema::dropIfExists('attempt_answers');
        Schema::dropIfExists('attempt_questions');
        Schema::dropIfExists('exam_attempts');
        Schema::dropIfExists('exam_settings');
        Schema::dropIfExists('question_media');
        Schema::dropIfExists('questions');
    }
};
