<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('current_tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
        });

        $tables = ['leads', 'lead_audits', 'search_sessions', 'message_templates', 'generated_pages', 'lead_activities'];
        foreach ($tables as $t) {
            Schema::table($t, function (Blueprint $table) {
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            });
        }

        // Data Migration: Seed default tenant and assign existing data
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Agência Padrão',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $users = DB::table('users')->get();
        foreach ($users as $user) {
            DB::table('users')->where('id', $user->id)->update(['current_tenant_id' => $tenantId]);
            DB::table('tenant_user')->insert([
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
                'role' => $user->role ?? 'operator',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($tables as $t) {
            DB::table($t)->update(['tenant_id' => $tenantId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['leads', 'lead_audits', 'search_sessions', 'message_templates', 'generated_pages', 'lead_activities'];
        foreach ($tables as $t) {
            Schema::table($t, function (Blueprint $table) {
                $table->dropForeign(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['current_tenant_id']);
            $table->dropColumn('current_tenant_id');
        });
    }
};
