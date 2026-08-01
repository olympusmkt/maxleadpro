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
        // 1. Add financial fields to leads
        Schema::table('leads', function (Blueprint $table) {
            $table->decimal('ticket_value', 12, 2)->default(0.00);
            $table->string('contract_file')->nullable();
            $table->string('contract_status')->default('sem_contrato'); // 'sem_contrato', 'ativo', 'cancelado', 'expirado'
        });

        // 2. Create lead activities history table
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lead_id')->index();
            $table->string('description');
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->timestamps();

            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_activities');
        
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['ticket_value', 'contract_file', 'contract_status']);
        });
    }
};
