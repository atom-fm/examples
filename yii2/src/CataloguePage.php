<?php

declare(strict_types=1);

namespace Catalogue;

use Atom\Yii2\Page;
use CatalogueData\Products;
use yii\web\NotFoundHttpException;

abstract class CataloguePage extends Page
{
    public readonly Products $products;

    protected function product(int $id): object
    {
        return $this->products->find($id) ?? throw new NotFoundHttpException("Product not found.");
    }
}
