<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ai_runs')) {
            Schema::create('ai_runs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedBigInteger('conversation_id')->nullable()->index();
                $table->unsignedBigInteger('generated_page_id')->nullable()->index();
                $table->string('kind', 30)->default('chat');
                $table->string('mode', 20)->default('page');
                $table->string('status', 20)->default('queued');
                $table->longText('prompt');
                $table->longText('reply')->nullable();
                $table->string('provider', 40)->nullable();
                $table->string('model', 140)->nullable();
                $table->unsignedInteger('tokens_in')->default(0);
                $table->unsignedInteger('tokens_out')->default(0);
                $table->unsignedInteger('tokens_total')->default(0);
                $table->decimal('cost_usd', 14, 8)->default(0);
                $table->decimal('cost_brl', 14, 8)->default(0);
                $table->unsignedInteger('duration_ms')->default(0);
                $table->text('error')->nullable();
                $table->longText('result')->nullable();
                $table->json('meta')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ai_run_steps')) {
            Schema::create('ai_run_steps', function (Blueprint $table) {
                $table->id();
                $table->foreignId('run_id')->constrained('ai_runs')->cascadeOnDelete();
                $table->unsignedInteger('sequence')->default(1);
                $table->string('phase', 40)->default('agent');
                $table->string('title', 180);
                $table->text('detail')->nullable();
                $table->string('status', 20)->default('done');
                $table->unsignedInteger('duration_ms')->default(0);
                $table->json('meta')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (Schema::hasTable('ai_edit_proposals') && ! Schema::hasColumn('ai_edit_proposals', 'run_id')) {
            Schema::table('ai_edit_proposals', function (Blueprint $table) {
                $table->unsignedBigInteger('run_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ai_edit_proposals') && Schema::hasColumn('ai_edit_proposals', 'run_id')) {
            Schema::table('ai_edit_proposals', function (Blueprint $table) {
                $table->dropColumn('run_id');
            });
        }

        Schema::dropIfExists('ai_run_steps');
        Schema::dropIfExists('ai_runs');
    }
};
