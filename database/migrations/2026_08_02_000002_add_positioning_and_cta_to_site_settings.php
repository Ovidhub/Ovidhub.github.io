<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('positioning')->nullable()->after('title');
            // Stored as settings so a calendar URL can replace the mailto fallback
            // from the admin panel, with no redeploy.
            $table->string('cta_label')->nullable()->after('positioning');
            $table->string('cta_url')->nullable()->after('cta_label');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['positioning', 'cta_label', 'cta_url']);
        });
    }
};
