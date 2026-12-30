<?php

declare(strict_types=1);

namespace App\Pages;

use Atom\Laravel\Page;
use Atom\Page\Uri;
use Workshop\ProductForm;
use CatalogueData\Products;

final class ProductFormPage extends Page
{
    public const string TEMPLATE = "catalogue::ProductFormPage";

    #[Uri("id")]
    public readonly ?int $productId;
    public readonly string $title;
    public readonly ProductForm $form;

    public function __construct(Products $products, ?object $product = null)
    {
        $this->productId = $product?->id;
        $this->title = $product === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($products, $product);
    }
}
