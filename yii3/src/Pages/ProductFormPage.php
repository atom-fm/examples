<?php

declare(strict_types=1);

namespace App\Pages;

use App\Forms\ProductForm;
use CatalogueData\Products;
use Atom\Page\FormModel;
use Atom\Page\PageRoute;
use Yiisoft\Validator\Validator;

#[PageRoute("/products/new", name: "products.create", title: "Add product")]
#[PageRoute("/products/{id}/edit", name: "products.edit", title: "Edit product")]
final class ProductFormPage extends CataloguePage
{
    #[FormModel]
    public readonly ProductForm $form;

    public function __construct(Products $store, private readonly Validator $validator)
    {
        parent::__construct($store);
    }

    public function init(): void
    {
        $product = $this->id === null ? null : $this->product();
        $this->form = new ProductForm($this->store, $product, $this->validator);
    }
}
