<?php

declare(strict_types=1);

use App\Application;
use Atom\Runtime\FrankenPhpWorker;

require dirname(__DIR__) . "/vendor/autoload.php";

$app = new Application();
if (($_SERVER["ATOM_FRANKENPHP"] ?? null) === "1") {
    (new FrankenPhpWorker($app))->run((int) ($_SERVER["MAX_REQUESTS"] ?? 500));
} else {
    $app->run();
}
