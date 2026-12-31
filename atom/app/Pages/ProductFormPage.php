<?php

declare(strict_types=1);

namespace App\Pages;

use App\Forms\ProductForm;
use Atom\Page\FormModel;
use Atom\Page\PageRoute;

#[PageRoute("/products/new")]
#[PageRoute("/products/{id}/edit")]
final class ProductFormPage extends CataloguePage
{
    #[FormModel]
    public ProductForm $form;

    public function init(): void
    {
        $this->title = $this->id === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($this->id === null ? null : $this->product());
    }
}
