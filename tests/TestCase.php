<?php

namespace Haykel\ActionMaker\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Haykel\ActionMaker\ActionMakerServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            ActionMakerServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app): void
    {
        // Setup default configuration
        config()->set('action-maker.namespace', 'Actions');
        config()->set('action-maker.class_suffix', 'Action');
        config()->set('action-maker.use_transactions', true);
        config()->set('action-maker.generate_tests', false);
    }
}
