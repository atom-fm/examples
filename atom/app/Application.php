<?php

declare(strict_types=1);

namespace App;

use App\Components\Layout;
use Atom\Components\Components;
use Atom\Di\ServiceProviderRegistry;
use Atom\Integration\View\ComponentModule;
use Atom\Module\ModuleRegistry;
use Atom\Modules\Client\Client;
use Atom\Page\PageRegistry;
use Atom\Page\PageServices;
use Atom\Security\CsrfMiddleware;
use Atom\Security\SecurityServices;
use Atom\Session\SessionServices;
use Atom\View\Component\ComponentRegistry;
use Atom\View\Component\Slot;

final class Application extends \Atom\Application
{
    protected function services(ServiceProviderRegistry $providers): void
    {
        $providers
            ->add(CatalogueServices::class)
            ->add(PageServices::class)
            ->add(SessionServices::class)
            ->add(SecurityServices::class);
    }

    protected function rootPath(): string
    {
        return dirname(__DIR__);
    }

    protected function modules(ModuleRegistry $modules): void
    {
        $modules->add(Client::module())->add(new ComponentModule(
            Components::definitions(),
            Components::resourceDirectory(),
            Components::DEFAULT_RESOURCE_PATH
        ));
    }

    protected function components(ComponentRegistry $components): void
    {
        $components->register("Slot", Slot::class)
            ->register("CatalogueLayout", Layout::class)
            ->discover(\CatalogueData\Catalogue::COMPONENTS);
    }

    protected function pages(PageRegistry $pages): void
    {
        $pages->directory("@app/Pages", middlewares: [CsrfMiddleware::class]);
        if (PHP_SAPI === "cli-server" && getenv("ATOM_BROWSER_TESTS") === "1") {
            $pages->directory(dirname(__DIR__) . "/tests/state", middlewares: [CsrfMiddleware::class]);
        }
    }
}
