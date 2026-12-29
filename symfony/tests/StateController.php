<?php

declare(strict_types=1);

namespace App\Tests;

use BrowserTests\Symfony\StatePage;

final class StateController
{
    public function __invoke(): StatePage
    {
        require_once dirname(__DIR__) . "/tests/state/Symfony.php";
        return new StatePage();
    }
}
