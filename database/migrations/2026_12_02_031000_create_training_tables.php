<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('module_slug', 64)->index();
            $table->string('step_slug', 64)->index();
            $table->string('status', 24)->default('not_started'); // not_started, in_progress, completed
            $table->unsignedInteger('xp_earned')->default(0);
            $table->unsignedTinyInteger('assertiveness_score')->default(0); // 0-100
            $table->boolean('quiz_correct')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->unsignedSmallInteger('backtracks_count')->default(0);
            $table->boolean('difficulty_flagged')->default(false);
            $table->text('difficulty_note')->nullable();
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'step_slug']);
        });

        Schema::create('training_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('module_slug', 64)->nullable()->index();
            $table->string('step_slug', 64)->nullable()->index();
            $table->string('event_type', 48)->index();
            $table->integer('xp_delta')->default(0);
            $table->string('description', 500);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('training_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('module_slug', 64)->nullable()->index();
            $table->string('step_slug', 64)->nullable()->index();
            $table->string('screen_context', 120)->nullable();
            $table->string('category', 40)->default('plataforma'); // plataforma, marketing, scripts_objecoes, fechamento, outro
            $table->string('priority', 20)->default('media'); // baixa, media, alta
            $table->text('question');
            $table->string('status', 24)->default('aberta'); // aberta, respondida
            $table->text('answer')->nullable();
            $table->unsignedBigInteger('answered_by')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_questions');
        Schema::dropIfExists('training_logs');
        Schema::dropIfExists('training_progress');
    }
};
