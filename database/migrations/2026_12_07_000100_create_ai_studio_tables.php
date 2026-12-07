<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('generated_page_id')->nullable()->index();
            $table->string('title')->nullable();
            $table->string('mode', 20)->default('page');
            $table->json('context')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
            $table->string('role', 20);
            $table->longText('content');
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_edit_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
            $table->foreignId('message_id')->nullable()->constrained('ai_messages')->nullOnDelete();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->string('kind', 20);
            $table->string('status', 20)->default('pending');
            $table->text('summary')->nullable();
            $table->longText('payload');
            $table->longText('diff')->nullable();
            $table->text('error')->nullable();
            $table->unsignedBigInteger('applied_by')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_edit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('ai_edit_proposals')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('backup_path')->nullable();
            $table->string('action', 20)->default('replace');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_edit_logs');
        Schema::dropIfExists('ai_edit_proposals');
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('ai_conversations');
    }
};
