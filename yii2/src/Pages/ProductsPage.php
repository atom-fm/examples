<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\PageRoute;
use CatalogueData\BrowsesProducts;

#[PageRoute("/", title: "Product catalogue")]
#[PageRoute("/products", title: "Product catalogue")]
#[PageRoute("/products/{id}/delete", title: "Product catalogue")]
final class ProductsPage extends CataloguePage
{
    use BrowsesProducts;

    public readonly ?object $deleteProduct;

    public function init(): void
    {
        $this->deleteProduct = $this->id === null ? null : $this->product($this->id);
        $this->loadProducts($this->store->all());
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $this->store->delete($this->deleteProduct?->id ?? $this->notFound("Product not found."));
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
