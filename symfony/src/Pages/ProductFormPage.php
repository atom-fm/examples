<?php

declare(strict_types=1);

namespace App\Pages;

use App\Forms\ProductForm;
use Atom\Page\FormModel;
use Atom\Page\PageRoute;
use CatalogueData\Products;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[PageRoute("/products/new", name: "product_new", title: "Add product")]
#[PageRoute("/products/{id}/edit", name: "product_edit", title: "Edit product")]
final class ProductFormPage extends CataloguePage
{
    #[FormModel]
    public readonly ProductForm $form;

    public function __construct(Products $store, private readonly ValidatorInterface $validator)
    {
        parent::__construct($store);
    }

    public function init(): void
    {
        $product = $this->id === null ? null : $this->product();
        $this->form = new ProductForm($this->store, $product, $this->validator);
    }
}
