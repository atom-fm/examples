<?php

declare(strict_types=1);

namespace App\Pages;

use Atom\Page\ActionResult;
use Atom\Page\FormModel;
use CatalogueData\BrowsesProducts;
use CatalogueData\ProductFilters;
use Atom\Page\PageAction;
use Atom\Page\PageRoute;

#[PageRoute("/")]
#[PageRoute("/products")]
#[PageRoute("/products/{id}/delete")]
final class ProductsPage extends CataloguePage
{
    use BrowsesProducts;

    #[FormModel]
    public ProductFilters $form;

    public ?object $deleteProduct = null;

    public function init(): void
    {
        $this->loadProducts($this->store->all());
        if ($this->id !== null) {
            $this->deleteProduct = $this->product();
        }
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $this->store->delete($this->product()->id);
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
