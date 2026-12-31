<?php

declare(strict_types=1);

namespace App;

use App\Pages\ProductFormPage;
use App\Pages\ProductsPage;
use Atom\Slim\AtomAssets;
use Atom\Slim\AtomView;
use Atom\Slim\PageResponder;
use Atom\View\Component\Slot;
use DI\Container;
use Slim\App;
use Slim\Factory\AppFactory;
use Workshop\CatalogueLayout;
use CatalogueData\Products;

final class Routes
{
    public static function create(): App
    {
        $container = new Container();
        $views = new AtomView(
            \CatalogueData\Catalogue::TEMPLATES,
            ["CatalogueLayout" => CatalogueLayout::class, "Slot" => Slot::class],
            \CatalogueData\Catalogue::COMPONENTS,
        );
        $container->set(AtomView::class, $views);

        $app = AppFactory::create(container: $container);
        AtomAssets::register($app);
        if (getenv("ATOM_BROWSER_TESTS") === "1" && PHP_SAPI === "cli-server") {
            require_once dirname(__DIR__) . "/tests/state/Slim.php";
            $app->map(["GET", "POST"], "/browser-state", fn ($request, $response) =>
                $container->get(\Atom\Slim\PageResponder::class)->respond(
                    $request, $response, new \BrowserTests\Slim\StatePage(),
                ));
        }
        $catalogue = function ($request, $response, array $args) use ($container) {
            $products = new Products();
            $product = isset($args["id"]) ? $products->find((int) $args["id"]) : null;
            if (isset($args["id"]) && $product === null) {
                return $response->withStatus(404);
            }
            $page = match ($args["operation"] ?? null) {
                "new", "edit" => new ProductFormPage($products, $product),
                default => new ProductsPage($products, $product),
            };
            return $container->get(PageResponder::class)->respond($request, $response, $page);
        };
        $app->get("/", $catalogue);
        $app->get("/products", $catalogue);
        $app->map(["GET", "POST"], "/products/{operation:new}", $catalogue);
        $app->map(["GET", "POST"], "/products/{id:[0-9]+}/{operation:edit|delete}", $catalogue);
        $app->addErrorMiddleware(false, true, true);

        return $app;
    }
}
