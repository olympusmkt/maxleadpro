<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->integer('aqc')->default(0);
            $table->string('niche')->nullable();
            $table->string('ddd', 5)->nullable();
            $table->string('website_type')->default('none'); // 'none', 'generic', 'custom'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['aqc', 'niche', 'ddd', 'website_type']);
        });
    }
};
