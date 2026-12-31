<?php

declare(strict_types=1);

namespace App\Pages;

use CatalogueData\Catalogue;
use CatalogueData\Products;
use Atom\Page\FromRoute;
use Atom\Page\Page;

abstract class CataloguePage extends Page
{
    public string $title = "Product catalogue";

    #[FromRoute]
    public ?int $id = null;

    public function __construct(protected readonly Products $store) {}

    public function pageTitle(): string
    {
        return $this->title;
    }

    public function template(): string
    {
        return Catalogue::TEMPLATES . "/" . (new \ReflectionClass($this))->getShortName() . ".atom.html";
    }

    protected function product(): object
    {
        return $this->store->find($this->id) ?? $this->notFound("Product not found.");
    }
}
