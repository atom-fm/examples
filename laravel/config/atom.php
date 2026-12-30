<?php

declare(strict_types=1);

use Atom\View\Component\Slot;
use Workshop\CatalogueLayout;

return [
    "component_directory" => \CatalogueData\Catalogue::COMPONENTS,
    "components" => ["CatalogueLayout" => CatalogueLayout::class, "Slot" => Slot::class],
];
