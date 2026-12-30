<?php

declare(strict_types=1);

namespace CatalogueData;

final readonly class Product
{
    public function __construct(
        public int $id,
        public string $name,
        public string $description,
        public int $price_cents,
    ) {}
}
