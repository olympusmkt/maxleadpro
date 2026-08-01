<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create("funnels", function (Blueprint $table) {
            $table->id();
            $table->foreignId("pipeline_id")->constrained("pipelines")->cascadeOnDelete();
            $table->string("name");
            $table->integer("order")->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void {
        Schema::dropIfExists("funnels");
    }
};
