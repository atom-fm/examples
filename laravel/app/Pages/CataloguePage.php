<?php

declare(strict_types=1);

namespace App\Pages;

use Atom\Laravel\Page;
use Atom\Page\FromRoute;
use CatalogueData\Products;

abstract class CataloguePage extends Page
{
    #[FromRoute]
    public ?int $id = null;

    public function __construct(protected readonly Products $store) {}

    protected function product(): object
    {
        return $this->store->find($this->id) ?? $this->notFound("Product not found.");
    }
}
