<?php

declare(strict_types=1);

namespace App\Pages;

use CatalogueData\Product;
use Atom\Page\FromRoute;
use Atom\Symfony\Page;
use CatalogueData\Products;

abstract class CataloguePage extends Page
{
    #[FromRoute]
    public ?int $id = null;

    public function __construct(protected readonly Products $store) {}

    protected function product(): Product
    {
        return $this->store->find($this->id) ?? $this->notFound("Product not found.");
    }
}
