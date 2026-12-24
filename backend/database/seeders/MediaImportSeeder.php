<?php

namespace Database\Seeders;

use App\Models\LibraryDashboardImage;
use App\Models\Media;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class MediaImportSeeder extends Seeder
{
    /**
     * Import local portfolio assets into the PostgreSQL media table idempotently.
     * Existing customized CMS references are preserved unless $force is true.
     */
    public function run(bool $force = false): void
    {
        $assets = $this->assetManifest();

        // 1. Hero profile avatar
        $this->importSettingAsset(
            'hero_avatar',
            'hero',
            $assets['avatar'],
            'avatars',
            'seed:hero_avatar',
            'eyob-profile.jpg',
            'image/jpeg',
            $force
        );

        // 2. Downloadable CV PDF
        $this->importSettingAsset(
            'cv_file_path',
            'site',
            $assets['cv'],
            'documents',
            'seed:cv_file',
            'Eyob_Wendmamagegn_CV.pdf',
            'application/pdf',
            $force
        );

        // 3. LMS Dashboard Screenshots (all 4 roles)
        $dashboards = [
            'administrator' => ['file' => $assets['lms_administrator'], 'name' => 'lms-administrator.png'],
            'librarian' => ['file' => $assets['lms_librarian'], 'name' => 'lms-librarian.png'],
            'teacher' => ['file' => $assets['lms_teacher'], 'name' => 'lms-teacher.png'],
            'student' => ['file' => $assets['lms_student'], 'name' => 'lms-student.png'],
        ];

        foreach ($dashboards as $role => $meta) {
            $dashboard = LibraryDashboardImage::where('role', $role)->first();
            if (!$dashboard) {
                $this->command?->warn("Dashboard role '{$role}' not found in DB — skipping.");
                continue;
            }

            if (!$force && !empty($dashboard->image_path)) {
                $this->command?->info("Dashboard '{$role}' already has an image — preserving existing.");
                continue;
            }

            $path = $this->resolveSourceFile($meta['file']);
            if (!$path) {
                $this->command?->warn("Source file missing for dashboard '{$role}' — skipping.");
                continue;
            }

            $previous = $dashboard->image_path;
            $media = Media::importFromPath(
                $path,
                'library-dashboards',
                "seed:lms_{$role}",
                $meta['name'],
                'image/png'
            );

            $dashboard->image_path = $media->relative_path;
            $dashboard->save();

            if ($force && $previous && $previous !== $media->relative_path) {
                Media::deleteByReference($previous);
            }

            $this->command?->info("Imported dashboard '{$role}' -> {$media->relative_path}");
        }

        // 4. Library Management System Project cover + gallery screenshot
        $lmsProject = Project::where('slug', 'library-management-system')->first();
        if ($lmsProject) {
            $projectPath = $this->resolveSourceFile($assets['project_lms_cover']);
            if ($projectPath) {
                if ($force || empty($lmsProject->cover_image)) {
                    $previous = $lmsProject->cover_image;
                    $media = Media::importFromPath(
                        $projectPath,
                        'projects',
                        'seed:project_lms_cover',
                        'lms-landing-cover.png',
                        'image/png'
                    );

                    $lmsProject->cover_image = $media->relative_path;
                    $lmsProject->save();

                    if ($force && $previous && $previous !== $media->relative_path) {
                        Media::deleteByReference($previous);
                    }

                    $this->command?->info("Imported LMS project cover -> {$media->relative_path}");
                } else {
                    $this->command?->info('LMS project already has a cover image — preserving existing.');
                }

                // Import gallery screenshot only if gallery is empty (or --force)
                if ($force || $lmsProject->images()->count() === 0) {
                    $galleryMedia = Media::importFromPath(
                        $projectPath,
                        'projects/gallery',
                        'seed:project_lms_gallery_1',
                        'lms-landing-gallery.png',
                        'image/png'
                    );

                    $lmsProject->images()->updateOrCreate(
                        ['image_path' => $galleryMedia->relative_path],
                        [
                            'caption' => 'Woldia University Library Management System',
                            'alt_text' => 'Woldia University Library Management System landing interface',
                            'sort_order' => 1,
                        ]
                    );

                    $this->command?->info("Imported LMS gallery image -> {$galleryMedia->relative_path}");
                } else {
                    $this->command?->info('LMS project already has gallery images — preserving existing.');
                }
            } else {
                $this->command?->warn('Source file missing for LMS project cover — skipping.');
            }
        } else {
            $this->command?->warn("Project 'library-management-system' not found in DB — skipping.");
        }
    }

    /**
     * Import a single site_settings media file if missing (or when forced).
     */
    private function importSettingAsset(
        string $settingKey,
        string $group,
        array $candidatePaths,
        string $folder,
        string $sourceKey,
        string $originalName,
        string $mimeType,
        bool $force
    ): void {
        $existing = SiteSetting::getValue($settingKey);
        if (!$force && !empty($existing)) {
            $this->command?->info("Setting '{$settingKey}' already has a file — preserving existing.");
            return;
        }

        $path = $this->resolveSourceFile($candidatePaths);
        if (!$path) {
            $this->command?->warn("Source file missing for '{$settingKey}' — skipping.");
            return;
        }

        $media = Media::importFromPath($path, $folder, $sourceKey, $originalName, $mimeType);
        SiteSetting::setValue($settingKey, $media->relative_path, $group);

        if ($force && $existing && $existing !== $media->relative_path) {
            Media::deleteByReference($existing);
        }

        $this->command?->info("Imported '{$settingKey}' -> {$media->relative_path}");
    }

    /**
     * Return the first existing absolute path among candidates.
     */
    private function resolveSourceFile(array $candidates): ?string
    {
        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Candidate paths (prefers local storage/app/public uploads, falls back to tracked database/seed-assets).
     */
    private function assetManifest(): array
    {
        $publicStorage = storage_path('app/public');
        $seedAssets = database_path('seed-assets');

        return [
            'avatar' => [
                $publicStorage . '/avatars/Aximj36hrB3aVR62sASja11IOAmhmmqDMHhKgJsU.jpg',
                $publicStorage . '/avatars/oDD9XYlZrrkOpeK030BzGydC0yzDVye0zSIBh3KW.jpg',
                $seedAssets . '/avatar.jpg',
            ],
            'cv' => [
                $publicStorage . '/documents/fCjTFWLPdak44SJyMfrGd8Qx7LfV8ScpaiPlIfLH.pdf',
                $seedAssets . '/cv.pdf',
            ],
            'lms_administrator' => [
                $publicStorage . '/library-dashboards/7niVp8yVyxG4yT9SadaFIywD9vc8RhLRYwdAZUwF.png',
                $seedAssets . '/lms-administrator.png',
            ],
            'lms_librarian' => [
                $publicStorage . '/library-dashboards/p7KDuZzRGT82xtGGBIZTiDoTdjKxerAuSBsLbuKZ.png',
                $seedAssets . '/lms-librarian.png',
            ],
            'lms_teacher' => [
                $publicStorage . '/library-dashboards/d2suZtHjqsF0wltPKIIxdOufSyJbv6T2Lysa6rWX.png',
                $seedAssets . '/lms-teacher.png',
            ],
            'lms_student' => [
                $publicStorage . '/library-dashboards/jq5B73Cvk1icZCGHJqFDGJnstcnLmewWs6YIku0F.png',
                $seedAssets . '/lms-student.png',
            ],
            'project_lms_cover' => [
                $publicStorage . '/projects/aVIhH1FMUgJJnoGN7G8RwixYL8QGJaiooEKiiEB5.png',
                $publicStorage . '/projects/gallery/1LTEbwAROI7u7pmyvTY9cQt7kPaMSbtWgYbv3KTS.png',
                $seedAssets . '/project-lms-cover.png',
            ],
        ];
    }
}
