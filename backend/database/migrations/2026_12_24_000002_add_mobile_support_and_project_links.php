<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'project_type')) {
                $table->string('project_type', 40)->default('web')->after('category_id');
            }
            if (!Schema::hasColumn('projects', 'play_store_url')) {
                $table->string('play_store_url', 500)->nullable()->after('github_url');
            }
            if (!Schema::hasColumn('projects', 'app_store_url')) {
                $table->string('app_store_url', 500)->nullable()->after('play_store_url');
            }
            if (!Schema::hasColumn('projects', 'download_url')) {
                $table->string('download_url', 500)->nullable()->after('app_store_url');
            }
        });

        // Ensure Mobile Applications category exists (idempotent — safe on existing production DB)
        if (Schema::hasTable('categories')) {
            $exists = DB::table('categories')->where('slug', 'mobile-applications')->exists();
            if (!$exists) {
                $now = now();
                DB::table('categories')->insert([
                    'name' => 'Mobile Applications',
                    'slug' => 'mobile-applications',
                    'description' => 'Cross-platform and native mobile apps for Android and iOS.',
                    'sort_order' => 6,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Ensure common mobile app technologies exist (idempotent)
        if (Schema::hasTable('technologies')) {
            $mobileTechs = ['Flutter', 'Dart', 'React Native', 'Expo', 'Kotlin', 'Firebase', 'Android', 'iOS'];
            $now = now();

            foreach ($mobileTechs as $name) {
                if (!DB::table('technologies')->where('name', $name)->exists()) {
                    DB::table('technologies')->insert([
                        'name' => $name,
                        'slug' => Str::slug($name),
                        'icon' => Str::slug($name),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            foreach (['project_type', 'play_store_url', 'app_store_url', 'download_url'] as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
