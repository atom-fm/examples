<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\PageRoute;
use Yii;
use Catalogue\ProductForm;

#[PageRoute("/products/new", name: "products.create")]
#[PageRoute("/products/{id}/edit", name: "products.edit")]
final class ProductFormPage extends CataloguePage
{
    public readonly string $title;
    public readonly ProductForm $form;

    public function template(): string
    {
        return \CatalogueData\Catalogue::TEMPLATES . "/ProductFormPage.atom.html";
    }

    public function init(): void
    {
        parent::init();
        $product = $this->productId === null ? null : $this->product($this->productId);
        $this->title = Yii::app()->controller->pageTitle = $product === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($this->store, $product);
    }
}
