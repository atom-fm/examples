<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\FromRoute;
use Atom\Yii1\Page;
use CatalogueData\Products;

abstract class CataloguePage extends Page
{
    #[FromRoute("id")]
    public ?int $productId = null;

    public function __construct(protected readonly Products $store) {}

    protected function product(int $id): object
    {
        return $this->store->find($id) ?? $this->notFound("Product not found.");
    }
}
