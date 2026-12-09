<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_kits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->string('slug')->unique();
            $table->string('sector_slug', 120)->index();
            $table->string('style_key', 80)->default('default')->index();
            $table->string('name');
            $table->string('status', 20)->default('approved')->index();
            $table->json('slots')->nullable();
            $table->string('source', 20)->default('ai');
            $table->string('license', 120)->nullable();
            $table->string('model_image', 140)->nullable();
            $table->string('model_video', 140)->nullable();
            $table->decimal('cost_total', 12, 6)->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::table('ai_media_jobs', function (Blueprint $table) {
            if (! Schema::hasColumn('ai_media_jobs', 'profile')) {
                $table->string('profile', 30)->default('economy')->index();
            }
            if (! Schema::hasColumn('ai_media_jobs', 'estimated_cost')) {
                $table->decimal('estimated_cost', 12, 6)->nullable();
            }
            if (! Schema::hasColumn('ai_media_jobs', 'budget_cap')) {
                $table->decimal('budget_cap', 12, 6)->nullable();
            }
            if (! Schema::hasColumn('ai_media_jobs', 'cache_key')) {
                $table->string('cache_key', 64)->nullable()->index();
            }
            if (! Schema::hasColumn('ai_media_jobs', 'media_kit_id')) {
                $table->unsignedBigInteger('media_kit_id')->nullable()->index();
            }
            if (! Schema::hasColumn('ai_media_jobs', 'reused_asset_id')) {
                $table->unsignedBigInteger('reused_asset_id')->nullable()->index();
            }
        });

        Schema::table('media_assets', function (Blueprint $table) {
            if (! Schema::hasColumn('media_assets', 'media_kit_id')) {
                $table->unsignedBigInteger('media_kit_id')->nullable()->index();
            }
            if (! Schema::hasColumn('media_assets', 'reusable')) {
                $table->boolean('reusable')->default(false)->index();
            }
            if (! Schema::hasColumn('media_assets', 'license')) {
                $table->string('license', 120)->nullable();
            }
            if (! Schema::hasColumn('media_assets', 'prompt_hash')) {
                $table->string('prompt_hash', 64)->nullable()->index();
            }
            if (! Schema::hasColumn('media_assets', 'model')) {
                $table->string('model', 140)->nullable();
            }
            if (! Schema::hasColumn('media_assets', 'cost')) {
                $table->decimal('cost', 12, 6)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('media_assets', function (Blueprint $table) {
            foreach (['media_kit_id', 'reusable', 'license', 'prompt_hash', 'model', 'cost'] as $column) {
                if (Schema::hasColumn('media_assets', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('ai_media_jobs', function (Blueprint $table) {
            foreach (['profile', 'estimated_cost', 'budget_cap', 'cache_key', 'media_kit_id', 'reused_asset_id'] as $column) {
                if (Schema::hasColumn('ai_media_jobs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::dropIfExists('media_kits');
    }
};
