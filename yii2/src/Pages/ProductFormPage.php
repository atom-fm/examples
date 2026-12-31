<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Atom\Page\PageRoute;
use Catalogue\ProductForm;

#[PageRoute("/products/new", title: "Add product")]
#[PageRoute("/products/{id}/edit", title: "Edit product")]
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
        $product = $this->id === null ? null : $this->product($this->id);
        $this->title = $product === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($this->store, $product);
    }
}
