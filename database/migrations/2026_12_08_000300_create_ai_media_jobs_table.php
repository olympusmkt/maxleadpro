<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_media_jobs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->foreignId('conversation_id')->nullable()->constrained('ai_conversations')->nullOnDelete();
            $table->foreignId('proposal_id')->nullable()->constrained('ai_edit_proposals')->nullOnDelete();
            $table->unsignedBigInteger('generated_page_id')->nullable()->index();
            $table->string('kind', 20)->default('image'); // image | video
            $table->string('status', 20)->default('queued'); // queued | processing | completed | failed | cancelled
            $table->string('provider', 40)->default('openrouter');
            $table->string('model', 140)->nullable();
            $table->text('prompt');
            $table->json('params')->nullable();
            $table->string('target_key', 60)->nullable();
            $table->string('label')->nullable();
            $table->string('remote_id', 120)->nullable();
            $table->string('polling_url', 500)->nullable();
            $table->unsignedBigInteger('result_media_id')->nullable()->index();
            $table->string('url', 1000)->nullable();
            $table->text('error')->nullable();
            $table->json('usage')->nullable();
            $table->decimal('cost', 12, 6)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_media_jobs');
    }
};
