<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update live site_settings copy once to reflect Laravel web focus, Flutter mobile apps, and graphic design.
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $now = now();
        $updates = [
            'site_tagline' => 'Web Developer (Laravel) | Flutter Mobile Apps | Graphic Design',
            'hero_roles' => json_encode([
                'Laravel Developer',
                'Full-Stack Web Developer',
                'Flutter Mobile App Developer',
                'Vue.js Developer',
                'Graphic Designer',
            ]),
            'hero_bio' => "I'm a web and mobile developer specializing in Laravel, building fast and reliable web applications, cross-platform Flutter mobile apps, and clean graphic designs. I enjoy solving real-world problems, writing maintainable code, and turning ideas into polished digital experiences.",
            'about_bio' => "My name is Eyob Wendmamagegn. I am a software developer and Woldia University graduate based in Ethiopia, focused on building practical, modern digital products that solve real-world problems.\n\nI specialize in web development with a strong focus on Laravel and Vue.js — designing scalable backends, clean RESTful APIs, and responsive user interfaces. Alongside web engineering, I build cross-platform mobile applications with Flutter for Android and iOS, and I also work on graphic design to bring strong visual identity and polished presentation to every project.\n\nMy goal is to keep growing as a full-stack engineer and designer, combining reliable Laravel systems, smooth Flutter mobile experiences, and clean visuals into software that makes people's work easier.",
            'footer_bio' => 'Web developer specializing in Laravel, Flutter mobile app development, and creative graphic design.',
        ];

        foreach ($updates as $key => $value) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $value,
                    'group' => 'general',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Content update migration is intentionally non-destructive on rollback.
    }
};
