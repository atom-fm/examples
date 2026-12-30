<?php

declare(strict_types=1);

namespace App\Page;

use CatalogueData\Product;
use Atom\Page\Uri;
use Atom\Symfony\Page;
use CatalogueData\Products;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ProductFormPage extends Page
{
    public const string TEMPLATE = "ProductFormPage";

    #[Uri("id")]
    public readonly ?int $productId;

    public readonly string $title;
    public readonly ProductForm $form;

    public function __construct(
        Products $products,
        ?Product $product,
        ValidatorInterface $validator,
    ) {
        $this->productId = $product?->id;
        $this->title = $product === null ? "Add product" : "Edit product";
        $this->form = new ProductForm($products, $product, $validator);
    }
}
