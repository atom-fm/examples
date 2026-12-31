<?php

declare(strict_types=1);

namespace Catalogue\Forms;

use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Yii1\Form;
use Catalogue\Models\ProductInput;
use CatalogueData\Products;
use CatalogueData\Price;

final class ProductForm extends Form
{
    public string $name;
    public string $description;
    public string $price;

    public function __construct(private readonly Products $products, private readonly ?object $product)
    {
        $this->name = $product->name ?? "";
        $this->description = $product->description ?? "";
        $this->price = $product ? Price::format($product->price_cents) : "";
    }

    protected function fields(): array
    {
        return ["name", "description", "price"];
    }

    #[PageAction]
    public function submit(bool $commit): ?ActionResult
    {
        $valid = $this->validate(new ProductInput());
        if (!$valid || !$commit) {
            return null;
        }

        $this->products->save($this->product?->id, $this->name, $this->description, Price::cents($this->price));
        return ActionResult::saved(
            $this->product === null ? "Product added to the catalogue." : "Product changes saved.",
            "/products",
        );
    }
}
