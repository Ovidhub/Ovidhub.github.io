<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // [{label, url, platform, note}] — web demos, APK downloads, TestFlight
            // or Expo Go links. Empty hides the whole "Try it" block, so a case
            // study never advertises a demo that doesn't exist.
            $table->json('demo_links')->nullable()->after('screenshots');
            // ["step one", "step two", ...] — what to actually do in the demo.
            $table->json('demo_steps')->nullable()->after('demo_links');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['demo_links', 'demo_steps']);
        });
    }
};
