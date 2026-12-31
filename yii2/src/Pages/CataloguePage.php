<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\FromRoute;
use Atom\Yii2\RoutedPage;
use CatalogueData\Products;
use yii\web\NotFoundHttpException;

abstract class CataloguePage extends RoutedPage
{
    #[FromRoute]
    public ?int $id = null;

    protected readonly Products $store;

    public function init(): void
    {
        $this->store = new Products();
    }

    protected function product(int $id): object
    {
        return $this->store->find($id) ?? throw new NotFoundHttpException("Product not found.");
    }
}
