<?php

namespace Fr3on\Sage\Tests;

use Fr3on\Sage\SageServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            SageServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
        config()->set('sage.pulse', false);
    }
}
