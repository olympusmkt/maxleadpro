<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('badge')->nullable();
            $table->text('description')->nullable();
            $table->string('accent', 20)->default('#7C5CFF');
            $table->string('surface', 20)->default('#0B0F1A');
            $table->string('icon', 60)->default('fa-layer-group');
            $table->string('base_template')->default('template-base');
            $table->string('blade_path');
            $table->json('default_copy')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_templates');
    }
};
