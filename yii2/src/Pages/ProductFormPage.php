<?php

declare(strict_types=1);

namespace Catalogue\Pages;

use Catalogue\Forms\ProductForm;
use Atom\Page\FormModel;
use Atom\Page\PageRoute;

#[PageRoute("/products/new", title: "Add product")]
#[PageRoute("/products/{id}/edit", title: "Edit product")]
final class ProductFormPage extends CataloguePage
{
    #[FormModel]
    public readonly ProductForm $form;

    public function init(): void
    {
        $product = $this->id === null ? null : $this->product($this->id);
        $this->form = new ProductForm($this->store, $product);
    }
}
