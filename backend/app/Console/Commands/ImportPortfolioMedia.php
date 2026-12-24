<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\MediaImportSeeder;
use Database\Seeders\PortfolioContentSeeder;
use Illuminate\Console\Command;

class ImportPortfolioMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'portfolio:import-media
                            {--force : Overwrite existing media references even if already set}
                            {--seed-if-empty : Seed admin user, portfolio content, and initial media only if the database is empty}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import local portfolio images and CV PDF into the PostgreSQL media table';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $seedIfEmpty = (bool) $this->option('seed-if-empty');
        $shouldImportMedia = !$seedIfEmpty;

        if ($seedIfEmpty) {
            $hasUsers = User::query()->exists();
            $hasProjects = Project::query()->exists();
            $hasMedia = Media::query()->exists();

            if (!$hasUsers) {
                $this->info('No users found — running AdminUserSeeder...');
                $this->call(AdminUserSeeder::class);
            }

            if (!$hasProjects) {
                $this->info('No projects found — running PortfolioContentSeeder...');
                $this->call(PortfolioContentSeeder::class);
                $shouldImportMedia = true;
            }

            if (!$hasMedia) {
                $shouldImportMedia = true;
            }

            if (!$shouldImportMedia) {
                $this->info('Database and media already populated — skipping initial import.');
                return self::SUCCESS;
            }
        }

        $seeder = new MediaImportSeeder();
        $seeder->setCommand($this);
        $seeder->run((bool) $this->option('force'));

        $this->info('Portfolio media import complete.');

        return self::SUCCESS;
    }
}
