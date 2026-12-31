<?php

declare(strict_types=1);

namespace App\Web\Catalogue;

use CatalogueData\Product;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\PageRoute;
use CatalogueData\BrowsesProducts;
use CatalogueData\ProductFilters;

#[PageRoute("/", name: "home")]
#[PageRoute("/products", name: "products")]
#[PageRoute("/products/{id}/delete", name: "products.confirm-delete")]
final class ProductsPage extends CataloguePage
{
    use BrowsesProducts;

    public readonly ProductFilters $form;

    public readonly ?Product $deleteProduct;

    public function init(): void
    {
        $this->deleteProduct = $this->id === null ? null : $this->product();
        $this->loadProducts($this->store->all());
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        if ($this->deleteProduct === null) {
            $this->notFound("Product not found.");
        }
        $this->store->delete($this->deleteProduct->id);
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
