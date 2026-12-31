<?php

declare(strict_types=1);

use Workshop\CatalogueLayout;

return [
    "component_directory" => \CatalogueData\Catalogue::COMPONENTS,
    "components" => ["CatalogueLayout" => CatalogueLayout::class],
];
