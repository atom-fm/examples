<?php

declare(strict_types=1);

namespace App\Page;

use App\Catalogue\ProductInput;
use CatalogueData\Product;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use CatalogueData\Products;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ProductForm extends ProductInput
{
    public function __construct(
        private readonly Products $products,
        private readonly ?Product $product,
        private readonly ValidatorInterface $validator,
    ) {
        parent::__construct(
            $product->name ?? "",
            $product->description ?? "",
            $product ? number_format($product->price_cents / 100, 2, ".", "") : "",
        );
    }

    #[PageAction]
    public function submit(bool $commit): ?ActionResult
    {
        if (!$this->validate($this->validator) || !$commit) {
            return null;
        }

        $this->products->save($this->product?->id, $this->name, $this->description, $this->priceCents());
        return ActionResult::saved(
            $this->product === null ? "Product added to the catalogue." : "Product changes saved.",
            "/products",
        );
    }
}
