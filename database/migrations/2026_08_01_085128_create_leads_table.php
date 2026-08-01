<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create("leads", function (Blueprint $table) {
            $table->id();
            $table->foreignId("agency_id")->constrained("agencies")->cascadeOnDelete();
            $table->foreignId("funnel_id")->nullable()->constrained("funnels")->nullOnDelete();
            $table->string("name");
            $table->string("email")->nullable();
            $table->string("phone")->nullable();
            $table->string("document")->nullable();
            $table->string("domain")->nullable();
            $table->decimal("latitude", 10, 8)->nullable();
            $table->decimal("longitude", 11, 8)->nullable();
            $table->integer("score")->default(0);
            $table->string("status")->default("new");
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes para performance e deduplicação
            $table->index(["agency_id", "email"]);
            $table->index(["agency_id", "phone"]);
            $table->index(["agency_id", "document"]);
            $table->index(["agency_id", "domain"]);
        });
    }
    public function down(): void {
        Schema::dropIfExists("leads");
    }
};
