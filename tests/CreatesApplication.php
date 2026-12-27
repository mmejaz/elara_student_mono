<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use RuntimeException;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $this->refuseRealDatabase($app);
        $this->useMainMigrations($app);

        return $app;
    }

    /** This project has no migrations. The tables come from the main project, next to this one. */
    private function useMainMigrations(Application $app): void
    {
        $path = $app->basePath('../react_inside_laravel_with_antd/database/migrations');

        if (! is_dir($path)) {
            throw new RuntimeException("The tests need the main project's migrations in {$path}.");
        }

        $app['migrator']->path($path);
    }

    /** RefreshDatabase deletes every table it finds, so it must never find a real one. */
    private function refuseRealDatabase(Application $app): void
    {
        $connection = $app['config']['database.default'];

        if ($app['config']["database.connections.{$connection}.database"] !== ':memory:') {
            throw new RuntimeException(
                'Tests only run on the in-memory SQLite database of phpunit.xml. Run "php artisan config:clear" and try again.',
            );
        }
    }
}
