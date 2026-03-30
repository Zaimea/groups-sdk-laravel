<?php

declare(strict_types=1);

namespace ZWS\Groups\SDK;

use Illuminate\Support\ServiceProvider;
use ZWS\Groups\SDK\SDKManager;
use ZWS\Groups\SDK\Support\AccountsTokenChecks;
use ZWS\Groups\SDK\Support\ProductionSecurityChecks;

/**
 * Zaimea Groups SDK for PHP service provider for Laravel applications
 */
class GroupsServiceProvider extends ServiceProvider
{
    use AccountsTokenChecks;
    
    const VERSION = '1.0';

    /**
     * Bootstrap the configuration
     *
     * @return void
     */
    public function boot()
    {
        ProductionSecurityChecks::assertForEnvironment((string) app()->environment());

        if ($this->app->runningInConsole()) {
            $this->publishes(
                [__DIR__.'/../config/groups_sdk.php' => config_path('groups_sdk.php')],
                'groups_sdk'
            );
        };
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/groups_sdk.php',
            'groups_sdk'
        );

        $this->app->singleton(SDKManager::class, function ($app) {
            $token = $this->getToken();
            
            if (!$token) {
                throw new \RuntimeException('No authentication token available');
            }
            
            return new SDKManager($token);
        });
    }
}
