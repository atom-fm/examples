<?php

declare(strict_types=1);

namespace App\Forms;

use CatalogueData\Products;
use Atom\Page\ActionResult;
use Atom\Page\PageAction;
use Atom\Page\BoundForm;
use CatalogueData\Price;

final class ProductForm extends BoundForm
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
        $errors = [];
        if (mb_strlen($this->name) < 2 || mb_strlen($this->name) > 80) {
            $errors["name"][] = "Enter a name between 2 and 80 characters.";
        }
        if ($this->description === "" || mb_strlen($this->description) > 500) {
            $errors["description"][] = "Enter a description up to 500 characters.";
        }
        if (!preg_match('/\A[0-9]{1,6}(?:\.[0-9]{1,2})?\z/', $this->price)) {
            $errors["price"][] = "Enter a price such as 19.95.";
        }
        if (!$this->validationResult($errors) || !$commit) {
            return null;
        }

        $this->products->save($this->product?->id, $this->name, $this->description, Price::cents($this->price));
        return ActionResult::saved(
            $this->product === null ? "Product added to the catalogue." : "Product changes saved.",
            "/products",
        );
    }
}
