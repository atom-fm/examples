<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\PageRoute;
use CatalogueData\BrowsesProducts;
use CatalogueData\ProductFilters;
use yii\web\BadRequestHttpException;

#[PageRoute("/", title: "Product catalogue")]
#[PageRoute("/products", title: "Product catalogue")]
#[PageRoute("/products/{id}/delete", title: "Product catalogue")]
final class ProductsPage extends CataloguePage
{
    use BrowsesProducts;

    public readonly ProductFilters $form;

    public readonly ?object $deleteProduct;

    public function init(): void
    {
        parent::init();
        $this->deleteProduct = $this->id === null ? null : $this->product($this->id);
        $this->loadProducts($this->store->all());
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $id = $this->id ?? throw new BadRequestHttpException();
        $this->store->delete($id);
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
