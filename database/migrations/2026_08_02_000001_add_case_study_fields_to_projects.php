<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('is_case_study')->default(false)->after('featured');
            $table->boolean('published')->default(true)->after('is_case_study');
            $table->string('role')->nullable()->after('description');
            $table->text('problem')->nullable()->after('role');
            $table->string('status')->nullable()->after('problem');
            $table->text('status_detail')->nullable()->after('status');
            $table->json('stack')->nullable()->after('tags');
            $table->json('screenshots')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'is_case_study',
                'published',
                'role',
                'problem',
                'status',
                'status_detail',
                'stack',
                'screenshots',
            ]);
        });
    }
};
