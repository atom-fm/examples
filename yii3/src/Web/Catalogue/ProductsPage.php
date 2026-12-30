<?php

declare(strict_types=1);

namespace App\Web\Catalogue;

use CatalogueData\Product;
use CatalogueData\Products;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\Uri;
use Atom\Yii3\Page;

final class ProductsPage extends Page
{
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
        if ($this->productId === null) {
            return ActionResult::saved(location: "/products");
        }
        $this->products->delete($this->productId);
        return ActionResult::saved("Product deleted from the catalogue.", "/products");
    }
}
