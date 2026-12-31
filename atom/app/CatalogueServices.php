<?php

declare(strict_types=1);

namespace App;

use Atom\Di\Bindings;
use Atom\Di\ServiceProviderInterface;
use CatalogueData\Products;

final class CatalogueServices implements ServiceProviderInterface
{
    public function register(Bindings $bindings): void
    {
        $bindings->type(Products::class)->scoped();
    }
}
