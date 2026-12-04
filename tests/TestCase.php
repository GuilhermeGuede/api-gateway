<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $aplicacao = require Application::inferBasePath().'/bootstrap/app.php';

        if (file_exists('/dev/null')) {
            $aplicacao->useEnvironmentPath('/')->loadEnvironmentFrom('dev/null');
        }

        $this->traitsUsedByTest = array_flip(class_uses_recursive(static::class));
        $aplicacao->make(Kernel::class)->bootstrap();

        return $aplicacao;
    }
}
