<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Masbug\Flysystem\GoogleDriveAdapter;
use League\Flysystem\Filesystem;
use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleServiceDrive;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Registrar disco Google Drive
        Storage::extend('google', function ($app, $config) {
            $client = new GoogleClient();
            $client->setAuthConfig(storage_path('credentials/google-drive.json'));
            $client->addScope(GoogleServiceDrive::DRIVE);
            $service = new GoogleServiceDrive($client);
            
            $adapter = new GoogleDriveAdapter($service, $config['folder_id'] ?? null);
            return new Filesystem($adapter);
        });
    }
}

