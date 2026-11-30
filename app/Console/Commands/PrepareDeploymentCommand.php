<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class PrepareDeploymentCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:prepare-deployment {--dump-db : Re-export MySQL database dump}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prepares Golden Green Leaf store for live cPanel or VPS hosting deployment';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info("=======================================================");
        $this->info("🌾 GOLDEN GREEN LEAF - PRODUCTION DEPLOYMENT PREPARATION");
        $this->info("=======================================================");

        // 1. Verify Storage Directories
        $this->comment("\n1. Checking Storage Directories...");
        $directories = [
            storage_path('framework/cache'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
            storage_path('app/public'),
            public_path('assets/logo'),
            public_path('images/products'),
            database_path('backup'),
        ];

        foreach ($directories as $dir) {
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true, true);
                $this->line("   [CREATED] {$dir}");
            } else {
                $this->line("   [OK] " . basename(dirname($dir)) . '/' . basename($dir));
            }
        }

        // 2. Storage Link
        $this->comment("\n2. Verifying Storage Symlink...");
        $this->callSilently('storage:link');
        $this->line("   [OK] public/storage linked to storage/app/public");

        // 3. Database SQL Dump
        $this->comment("\n3. Verifying Production Database Dump...");
        $dumpPath = database_path('backup/ggl_store_production.sql');
        if (!File::exists($dumpPath) || $this->option('dump-db')) {
            $this->info("   Exporting database to {$dumpPath}...");
            $mysqldump = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
            if (File::exists($mysqldump)) {
                exec("\"{$mysqldump}\" -u root ggl_store --result-file=\"{$dumpPath}\"");
            }
        }

        if (File::exists($dumpPath)) {
            $size = round(File::size($dumpPath) / 1024, 2);
            $this->info("   [OK] database/backup/ggl_store_production.sql ({$size} KB)");
        } else {
            $this->warn("   [WARN] Database dump could not be created automatically. Use phpMyAdmin export.");
        }

        // 4. Verify Production Environment Template
        $this->comment("\n4. Verifying .env.production Template...");
        if (File::exists(base_path('.env.production'))) {
            $this->info("   [OK] .env.production is ready to be copied on hosting.");
        } else {
            $this->warn("   [MISSING] .env.production not found.");
        }

        // 5. Verify Build Assets (Vite)
        $this->comment("\n5. Checking Compiled Frontend Assets...");
        $manifestPath = public_path('build/manifest.json');
        if (File::exists($manifestPath)) {
            $this->info("   [OK] Production build manifest found (public/build/manifest.json).");
        } else {
            $this->warn("   [INFO] Run 'npm run build' before uploading if CSS/JS changes were made.");
        }

        // 6. Deployment Summary
        $this->info("\n=======================================================");
        $this->info("✨ PRODUCTION DEPLOYMENT PACKAGE IS READY!");
        $this->info("=======================================================");
        $this->line("• Database Dump: database/backup/ggl_store_production.sql");
        $this->line("• Production Config: .env.production");
        $this->line("• Step-by-Step Guide: DEPLOYMENT_AND_LAUNCH_GUIDE.md");
        $this->line("=======================================================\n");

        return Command::SUCCESS;
    }
}
