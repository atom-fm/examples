<?php

declare(strict_types=1);

use Atom\Di\Bindings;
use Atom\Di\Injector;
use Atom\Yii1\AtomViewRenderer;
use Atom\Yii1\PageRoutes;
use Catalogue\Components\CatalogueLayout;
use CatalogueData\Products;

if (PHP_SAPI === "cli-server") {
    $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    if (preg_match("~^/assets/[a-zA-Z0-9_-]+/[a-zA-Z0-9_.-]+\.(css|js)$~D", $path)) {
        return false;
    }
}

$root = dirname(__DIR__);
require $root . "/vendor/autoload.php";
require $root . "/vendor/yiisoft/yii/framework/yii.php";

$directories = [$root . "/src/Pages"];
if (PHP_SAPI === "cli-server" && getenv("ATOM_BROWSER_TESTS") === "1") {
    $directories[] = $root . "/tests/state";
}
$pages = PageRoutes::discover(...$directories);
$bindings = Bindings::create();
$bindings->type(Products::class)->singleton();
$injector = Injector::create($bindings);

Yii::createWebApplication([
    "id" => "yii1-catalogue",
    "basePath" => $root,
    "controllerMap" => $pages->controllerMap(\CatalogueData\Catalogue::TEMPLATES, $injector->get(...)),
    "components" => [
        "request" => [
            "scriptUrl" => "/index.php",
            "enableCookieValidation" => true,
            "enableCsrfValidation" => true,
            "csrfTokenName" => "_csrf",
        ],
        "securityManager" => [
            "validationKey" => getenv("CATALOGUE_COOKIE_KEY") ?: (trim((string) @file_get_contents(dirname(__DIR__) . "/.cookie-key")) ?: throw new RuntimeException("Run composer install to generate the cookie key.")),
        ],
        "session" => ["sessionName" => "yii1catalogue"],
        "viewRenderer" => [
            "class" => AtomViewRenderer::class,
            "components" => ["CatalogueLayout" => CatalogueLayout::class],
            "componentDirectory" => \CatalogueData\Catalogue::COMPONENTS,
            "strictComponents" => true,
        ],
        "urlManager" => [
            "urlFormat" => "path",
            "showScriptName" => false,
            "useStrictParsing" => true,
            "rules" => $pages->rules(),
        ],
    ],
])->run();
