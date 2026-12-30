<?php

declare(strict_types=1);

namespace App\Pages;

use CatalogueData\Products;
use Atom\Di\Attributes\Inject;
use Atom\Page\ActionResult;
use Atom\Page\Form;
use Atom\Page\PageAction;
use Atom\Validation\Rules\MaxLength;
use Atom\Validation\Rules\MinLength;
use Atom\Validation\Rules\Pattern;
use Atom\Validation\Rules\Required;

final class ProductForm extends Form
{
    #[Required, MinLength(2), MaxLength(80)]
    public string $name;

    #[Required, MaxLength(500)]
    public string $description;

    #[Required, Pattern('/\A[0-9]{1,6}(?:\.[0-9]{1,2})?\z/', "Enter a price such as 19.95.")]
    public string $price;

    public function __construct(private readonly ?object $product)
    {
        $this->name = $product->name ?? "";
        $this->description = $product->description ?? "";
        $this->price = $product ? number_format($product->price_cents / 100, 2, ".", "") : "";
    }

    #[PageAction]
    public function submit(bool $commit, #[Inject(Products::class)] Products $products): ?ActionResult
    {
        $this->name = trim($this->name);
        $this->description = trim($this->description);
        $this->price = trim($this->price);
        if (!$this->validate() || !$commit) {
            return null;
        }

        [$dollars, $fraction] = array_pad(explode(".", $this->price), 2, "");
        $cents = (int) $dollars * 100 + (int) str_pad($fraction, 2, "0");
        $products->save($this->product?->id, $this->name, $this->description, $cents);
        return ActionResult::saved($this->product ? "Product changes saved." : "Product added to the catalogue.", "/products");
    }
}
