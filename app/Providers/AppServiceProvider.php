<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set default string length to 191 for MySQL compatibility
        Schema::defaultStringLength(191);
        
        $this->ensureStorageDirectoriesExist();
        $this->cleanCacheIfNeeded();
        $this->checkBuildDirectory();
    }

    /**
     * Ensure all required storage directories exist.
     */
    protected function ensureStorageDirectoriesExist(): void
    {
        $directories = [
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
        ];

        foreach ($directories as $directory) {
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0775, true);
            }
        }
    }

    /**
     * Clean Blade, config, and route cache on startup if in local environment.
     */
    protected function cleanCacheIfNeeded(): void
    {
        if (app()->environment('local', 'development')) {
            // Clean compiled Blade views
            $viewsPath = storage_path('framework/views');
            if (File::isDirectory($viewsPath)) {
                $files = File::glob($viewsPath . '/*.php');
                foreach ($files as $file) {
                    if (basename($file) !== '.gitkeep') {
                        File::delete($file);
                    }
                }
            }

            // Clean config cache if it exists
            $configCache = base_path('bootstrap/cache/config.php');
            if (File::exists($configCache)) {
                File::delete($configCache);
            }

            // Clean route cache if it exists
            $routeCache = base_path('bootstrap/cache/routes.php');
            if (File::exists($routeCache)) {
                File::delete($routeCache);
            }
        }
    }

    /**
     * Check if public/build directory exists and warn if missing.
     */
    protected function checkBuildDirectory(): void
    {
        $buildPath = public_path('build');
        $manifestPath = public_path('build/manifest.json');

        if (!File::isDirectory($buildPath) || !File::exists($manifestPath)) {
            \Log::warning('public/build directory or manifest.json is missing. Please pull the latest Git version to get the compiled assets.');
        }
    }
}
