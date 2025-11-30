<?php

namespace Haykel\ActionMaker;

use Haykel\ActionMaker\Console\Commands\MakeActionCommand;
use Illuminate\Support\ServiceProvider;

class ActionMakerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/action-maker.php',
            'action-maker'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            // Register the command
            $this->commands([
                MakeActionCommand::class,
            ]);

            // Publish config file
            $this->publishes([
                __DIR__ . '/../config/action-maker.php' => config_path('action-maker.php'),
            ], 'action-maker-config');

            // Publish stub files
            $this->publishes([
                __DIR__ . '/../stubs/action.stub' => base_path('stubs/action.stub'),
                __DIR__ . '/../stubs/pest.stub' => base_path('stubs/pest.stub'),
            ], 'action-maker-stubs');
        }
    }
}
