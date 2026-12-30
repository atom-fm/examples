<?php

declare(strict_types=1);

namespace Catalogue;

use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\Uri;
use CatalogueData\Products;
use CHttpException;

final class ProductsPage extends CataloguePage
{
    #[Uri("id")]
    public ?int $productId = null;

    public readonly ?object $deleteProduct;

    public function run(?int $id = null): void
    {
        $this->products = new Products();
        if ($this->id === "delete") {
            $this->productId = $id ?? throw new CHttpException(400, "Missing product ID.");
        }
        $this->deleteProduct = $this->productId === null ? null : $this->product($this->productId);
        $this->controller->pageTitle = "Product catalogue";
        $this->respond("ProductsPage");
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $id = $this->productId ?? throw new CHttpException(400, "Missing product ID.");
        $this->products->delete($id);
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
