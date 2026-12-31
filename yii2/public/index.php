<?php

declare(strict_types=1);

use Catalogue\Components\CatalogueLayout;
use Atom\Yii2\AtomViewRenderer;
use Atom\Yii2\PageBootstrap;
use CatalogueData\Products;
use yii\web\Application;

require dirname(__DIR__) . "/vendor/autoload.php";
require dirname(__DIR__) . "/vendor/yiisoft/yii2/Yii.php";

if (PHP_SAPI === "cli-server") {
    $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    if (preg_match("~^/assets/[a-zA-Z0-9_-]+/[a-zA-Z0-9_.-]+\.(css|js)$~D", $path)) {
        return false;
    }
}
$bootstrap = [[
    "class" => PageBootstrap::class,
    "directory" => "@app/src/Pages",
    "templateDirectory" => \CatalogueData\Catalogue::TEMPLATES,
]];

if (getenv("ATOM_BROWSER_TESTS") === "1" && PHP_SAPI === "cli-server") {
    $bootstrap[] = [
        "class" => PageBootstrap::class,
        "controllerId" => "browser-test",
        "directory" => dirname(__DIR__) . "/tests/state",
        "templateDirectory" => dirname(__DIR__) . "/tests/state",
    ];
}

(new Application([
    "id" => "yii2-catalogue",
    "basePath" => dirname(__DIR__),
    "bootstrap" => $bootstrap,
    "container" => ["singletons" => [Products::class => Products::class]],
    "layout" => "main.php",
    "components" => [
        "request" => [
            "cookieValidationKey" => getenv("CATALOGUE_COOKIE_KEY") ?: (trim((string) @file_get_contents(dirname(__DIR__) . "/.cookie-key")) ?: throw new RuntimeException("Run composer install to generate the cookie key.")),
            "scriptUrl" => "/index.php",
        ],
        "session" => ["name" => "yii2catalogue"],
        "view" => [
            "defaultExtension" => "atom.html",
            "renderers" => [
                "html" => [
                    "class" => AtomViewRenderer::class,
                    "components" => ["CatalogueLayout" => CatalogueLayout::class],
                    "componentDirectory" => \CatalogueData\Catalogue::COMPONENTS,
                    "strictComponents" => true,
                ],
            ],
        ],
        "urlManager" => [
            "enablePrettyUrl" => true,
            "showScriptName" => false,
            "enableStrictParsing" => true,
        ],
    ],
]))->run();
