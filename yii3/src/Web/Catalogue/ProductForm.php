<?php

declare(strict_types=1);

namespace App\Web\Catalogue;

use CatalogueData\Product;
use App\Catalogue\ProductInput;
use CatalogueData\Products;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Yiisoft\Validator\Validator;
use CatalogueData\Price;

final class ProductForm extends ProductInput
{
    public function __construct(
        private readonly Products $products,
        private readonly ?Product $product,
        private readonly Validator $validator,
    ) {
        parent::__construct(
            $product->name ?? "",
            $product->description ?? "",
            $product ? Price::format($product->price_cents) : "",
        );
    }

    #[PageAction]
    public function submit(bool $commit): ?ActionResult
    {
        if (!$this->validate($this->validator) || !$commit) {
            return null;
        }

        $this->products->save($this->product?->id, $this->name, $this->description, Price::cents($this->price));
        return ActionResult::saved(
            $this->product === null ? "Product added to the catalogue." : "Product changes saved.",
            "/products",
        );
    }
}
