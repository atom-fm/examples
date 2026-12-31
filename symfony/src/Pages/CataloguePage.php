<?php

declare(strict_types=1);

namespace App\Pages;

use CatalogueData\Product;
use Atom\Page\FromRoute;
use Atom\Symfony\RoutedPage;
use CatalogueData\Products;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

abstract class CataloguePage extends RoutedPage
{
    #[FromRoute]
    public ?int $id = null;

    public function __construct(protected readonly Products $store) {}

    protected function product(): Product
    {
        return $this->store->find($this->id) ?? throw new NotFoundHttpException("Product not found.");
    }
}
