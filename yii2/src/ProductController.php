<?php

declare(strict_types=1);

namespace Catalogue;

use yii\web\Controller;

final class ProductController extends Controller
{
    public function getViewPath(): string
    {
        return dirname(__DIR__) . "/views/products";
    }

    public function actions(): array
    {
        $tests = [];
        if (getenv("ATOM_BROWSER_TESTS") === "1" && PHP_SAPI === "cli-server") {
            require_once dirname(__DIR__) . "/tests/state/StatePage.php";
            $tests["browser-state"] = \BrowserTests\Yii2\StatePage::class;
        }

        return $tests + [
            "index" => ProductsPage::class,
            "delete" => ProductsPage::class,
            "new" => ProductFormPage::class,
            "edit" => ProductFormPage::class,
        ];
    }
}
