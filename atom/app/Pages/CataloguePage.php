<?php

declare(strict_types=1);

namespace App\Pages;

use App\Layout;
use CatalogueData\Products;
use Atom\Hydrator\Attributes\FromRoute;
use Atom\Page\Page;

abstract class CataloguePage extends Page
{
    public ?string $layout = Layout::class;
    public string $title = "Product catalogue";

    #[FromRoute]
    public ?int $id = null;

    public function __construct(protected readonly Products $products) {}

    protected function product(): object
    {
        return $this->products->find($this->id) ?? $this->notFound("Product not found.");
    }
}
