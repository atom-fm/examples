<?php

declare(strict_types=1);

namespace Catalogue;

use Atom\Page\Uri;
use CatalogueData\Products;
use CHttpException;

final class ProductFormPage extends CataloguePage
{
    #[Uri("id")]
    public ?int $productId = null;

    public readonly string $title;
    public readonly ProductForm $form;

    public function run(?int $id = null): void
    {
        $this->products = new Products();
        if ($this->id === "edit") {
            $this->productId = $id ?? throw new CHttpException(400, "Missing product ID.");
        }
        $product = $this->productId === null ? null : $this->product($this->productId);
        $this->title = $this->controller->pageTitle = $product === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($this->products, $product);
        $this->respond("ProductFormPage");
    }
}
