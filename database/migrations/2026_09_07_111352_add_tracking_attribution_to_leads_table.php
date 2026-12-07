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
            $table->string('fbp')->nullable()->after('whatsapp_last_contact_at');
            $table->string('fbc')->nullable()->after('fbp');
            $table->string('gclid')->nullable()->after('fbc');
            $table->string('fbclid')->nullable()->after('gclid');
            $table->string('utm_source')->nullable()->after('fbclid');
            $table->string('utm_medium')->nullable()->after('utm_source');
            $table->string('utm_campaign')->nullable()->after('utm_medium');
            $table->string('utm_content')->nullable()->after('utm_campaign');
            $table->string('utm_term')->nullable()->after('utm_content');
            $table->text('source_url')->nullable()->after('utm_term');
            $table->string('tracking_event_id')->nullable()->after('source_url');
            $table->timestamp('sst_last_dispatched_at')->nullable()->after('tracking_event_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'fbp', 'fbc', 'gclid', 'fbclid',
                'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term',
                'source_url', 'tracking_event_id', 'sst_last_dispatched_at'
            ]);
        });
    }
};
