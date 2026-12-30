<?php

declare(strict_types=1);

namespace App\Page;

use CatalogueData\Product;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\Uri;
use Atom\Symfony\Page;
use CatalogueData\Products;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ProductsPage extends Page
{
    public const string TEMPLATE = "ProductsPage";

    #[Uri("id")]
    public readonly ?int $productId;

    public function __construct(
        public readonly Products $products,
        public readonly ?Product $deleteProduct,
    ) {
        $this->productId = $deleteProduct?->id;
    }

    #[PageAction]
    public function delete(): ActionResult
    {
        $this->products->delete($this->productId ?? throw new NotFoundHttpException("Product not found."));
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
