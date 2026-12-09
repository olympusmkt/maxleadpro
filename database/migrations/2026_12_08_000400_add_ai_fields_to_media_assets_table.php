<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_assets', function (Blueprint $table) {
            if (! Schema::hasColumn('media_assets', 'source')) {
                $table->string('source', 20)->default('upload')->index(); // upload | ai-image | ai-video | client | sector
            }
            if (! Schema::hasColumn('media_assets', 'ai_media_job_id')) {
                $table->unsignedBigInteger('ai_media_job_id')->nullable()->index();
            }
            if (! Schema::hasColumn('media_assets', 'meta')) {
                $table->json('meta')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('media_assets', function (Blueprint $table) {
            foreach (['source', 'ai_media_job_id', 'meta'] as $column) {
                if (Schema::hasColumn('media_assets', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
