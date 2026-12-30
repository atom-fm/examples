<?php

declare(strict_types=1);

namespace Catalogue;

use Atom\Yii1\Page;
use CHttpException;
use CatalogueData\Products;

abstract class CataloguePage extends Page
{
    public readonly Products $products;

    protected function product(int $id): object
    {
        return $this->products->find($id) ?? throw new CHttpException(404, "Product not found.");
    }
}
