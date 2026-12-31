<?php

declare(strict_types=1);

namespace App\Pages;

use App\Forms\ProductForm;
use Atom\Page\FormModel;
use Atom\Page\PageRoute;

#[PageRoute("/products/new", name: "products.create", title: "Add product")]
#[PageRoute("/products/{id}/edit", name: "products.edit", title: "Edit product")]
final class ProductFormPage extends CataloguePage
{
    #[FormModel]
    public readonly ProductForm $form;

    public function init(): void
    {
        $product = $this->id === null ? null : $this->product();
        $this->form = new ProductForm($this->store, $product);
    }
}
