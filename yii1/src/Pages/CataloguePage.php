<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\FromRoute;
use Atom\Yii1\RoutedPage;
use CatalogueData\Products;
use CHttpException;

abstract class CataloguePage extends RoutedPage
{
    #[FromRoute("id")]
    public ?int $productId = null;

    protected readonly Products $store;

    public function init(): void
    {
        $this->store = new Products();
    }

    protected function product(int $id): object
    {
        return $this->store->find($id) ?? throw new CHttpException(404, "Product not found.");
    }
}
