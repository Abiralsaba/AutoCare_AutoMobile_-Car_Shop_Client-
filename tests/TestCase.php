<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $connection = $app['config']->get('database.connections.mariadb');
        if (! $app->environment('testing') || $app['config']->get('database.default') !== 'mariadb'
            || $connection['database'] !== 'auto_care_test_db' || $connection['username'] !== 'auto_care_test' || $connection['url']) {
            throw new RuntimeException('Tests require the dedicated .env.testing account and auto_care_test_db.');
        }

        return $app;
    }
}
