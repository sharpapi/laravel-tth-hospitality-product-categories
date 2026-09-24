<?php

declare(strict_types=1);

namespace SharpAPI\TthHospitalityProductCategories\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SharpAPI\TthHospitalityProductCategories\TthHospitalityProductCategoriesProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [TthHospitalityProductCategoriesProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('sharpapi-tth-hospitality-product-categories.api_key', 'test-key');
    }
}
