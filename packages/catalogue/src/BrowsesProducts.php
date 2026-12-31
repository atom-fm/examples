<?php

declare(strict_types=1);

namespace CatalogueData;

use Atom\Page\FormModel;
use Atom\Page\PageAction;
use Atom\Page\Uri;

trait BrowsesProducts
{
    #[Uri("q")]
    public string $search = "";

    #[Uri]
    public string $sort = "newest";

    #[Uri]
    public int $page = 1;

    #[FormModel]
    public ProductFilters $filters;

    public readonly array $sortOptions;
    public readonly ProductList $products;

    protected function loadProducts(array $products): void
    {
        $this->sortOptions = ProductFilters::SORTS;
        $this->filters = new ProductFilters();
        $this->search = trim($this->search);
        $this->sort = isset($this->sortOptions[$this->sort]) ? $this->sort : "newest";
        $this->products = new ProductList($products, $this->search, $this->sort, $this->page);
        $this->page = $this->products->page;
    }

    #[PageAction]
    public function apply(): void
    {
        $this->search = $this->filters->search;
        $this->sort = isset($this->sortOptions[$this->filters->sort]) ? $this->filters->sort : "newest";
        $this->page = 1;
    }

    #[PageAction]
    public function clear(): void
    {
        $this->search = "";
        $this->sort = "newest";
        $this->page = 1;
    }

    #[PageAction]
    public function previous(): void
    {
        $this->page = max(1, $this->page - 1);
    }

    #[PageAction]
    public function next(): void
    {
        $this->page = min($this->products->pages, $this->page + 1);
    }
}
