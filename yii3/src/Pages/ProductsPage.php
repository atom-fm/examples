<?php

declare(strict_types=1);

namespace App\Pages;

use CatalogueData\Product;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\PageRoute;
use CatalogueData\BrowsesProducts;

#[PageRoute("/", name: "home", title: "Product catalogue")]
#[PageRoute("/products", name: "products", title: "Product catalogue")]
#[PageRoute("/products/{id}/delete", name: "products.confirm-delete", title: "Product catalogue")]
final class ProductsPage extends CataloguePage
{
    use BrowsesProducts;

    public readonly ?Product $deleteProduct;

    public function init(): void
    {
        $this->deleteProduct = $this->id === null ? null : $this->product();
        $this->loadProducts($this->store->all());
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $this->store->delete($this->deleteProduct?->id ?? $this->notFound("Product not found."));
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
