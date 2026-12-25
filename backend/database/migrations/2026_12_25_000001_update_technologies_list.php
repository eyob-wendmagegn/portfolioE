<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Remove unused technologies and add Neon Database.
     */
    public function up(): void
    {
        if (!Schema::hasTable('technologies')) {
            return;
        }

        $toRemove = [
            'Expo',
            'Kotlin',
            'Firebase',
            'iOS',
            'React Native',
            'Sanctum',
            'TypeScript',
            'Axios',
        ];

        $idsToRemove = DB::table('technologies')
            ->whereIn('name', $toRemove)
            ->pluck('id');

        if ($idsToRemove->isNotEmpty()) {
            if (Schema::hasTable('project_technology')) {
                DB::table('project_technology')
                    ->whereIn('technology_id', $idsToRemove)
                    ->delete();
            }

            DB::table('technologies')
                ->whereIn('id', $idsToRemove)
                ->delete();
        }

        $name = 'Neon Database';
        if (!DB::table('technologies')->where('name', $name)->exists()) {
            $now = now();
            DB::table('technologies')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'icon' => Str::slug($name),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('technologies')) {
            return;
        }

        $neonIds = DB::table('technologies')->where('name', 'Neon Database')->pluck('id');
        if ($neonIds->isNotEmpty()) {
            if (Schema::hasTable('project_technology')) {
                DB::table('project_technology')->whereIn('technology_id', $neonIds)->delete();
            }
            DB::table('technologies')->whereIn('id', $neonIds)->delete();
        }

        $now = now();
        foreach (['Expo', 'Kotlin', 'Firebase', 'iOS', 'React Native', 'Sanctum', 'TypeScript', 'Axios'] as $name) {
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
};
