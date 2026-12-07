<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'awareness_level')) {
                $table->string('awareness_level', 32)->default('inconsciente')->index();
            }
            if (!Schema::hasColumn('leads', 'priority_tier')) {
                $table->string('priority_tier', 4)->default('C')->index();
            }
            if (!Schema::hasColumn('leads', 'profile_score')) {
                $table->unsignedTinyInteger('profile_score')->default(0)->index();
            }
            if (!Schema::hasColumn('leads', 'score_breakdown')) {
                $table->json('score_breakdown')->nullable();
            }
            if (!Schema::hasColumn('leads', 'normalized_phone')) {
                $table->string('normalized_phone', 32)->nullable()->index();
            }
            if (!Schema::hasColumn('leads', 'normalized_domain')) {
                $table->string('normalized_domain', 191)->nullable()->index();
            }
            if (!Schema::hasColumn('leads', 'contract_notes')) {
                $table->text('contract_notes')->nullable();
            }
            if (!Schema::hasColumn('leads', 'contract_started_at')) {
                $table->date('contract_started_at')->nullable();
            }
            if (!Schema::hasColumn('leads', 'contract_duration_months')) {
                $table->unsignedSmallInteger('contract_duration_months')->default(12);
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $cols = [
                'awareness_level',
                'priority_tier',
                'profile_score',
                'score_breakdown',
                'normalized_phone',
                'normalized_domain',
                'contract_notes',
                'contract_started_at',
                'contract_duration_months',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('leads', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
