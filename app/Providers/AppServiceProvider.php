<?php

namespace App\Providers;

use App\Auth\CustomSessionGuard;
use App\Models\Beneficiary;
use App\Policies\BeneficiaryPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        
        // Extend the session guard to use our custom guard with 24-hour remember token
        Auth::extend('session', function ($app, $name, array $config) {
            $provider = Auth::createUserProvider($config['provider'] ?? null);
            
            $guard = new CustomSessionGuard(
                $name,
                $provider,
                $app->make('session.store'), 
                $app['request']
            );

            // When using the remember me functionality, we need to set the cookie jar
            if (method_exists($guard, 'setCookieJar')) {
                $guard->setCookieJar($app['cookie']);
            }

            if (method_exists($guard, 'setRequest')) {
                $guard->setRequest($app->refresh('request', $guard, 'setRequest'));
            }

            return $guard;
        });
        
        $this->ensureStorageDirectoriesExist();
        $this->cleanCacheIfNeeded();
        $this->checkBuildDirectory();

        Gate::policy(Beneficiary::class, BeneficiaryPolicy::class);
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
