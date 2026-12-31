<?php

declare(strict_types=1);

use App\Components\CatalogueLayout;

return [
    "template_directory" => \CatalogueData\Catalogue::TEMPLATES,
    "component_directory" => \CatalogueData\Catalogue::COMPONENTS,
    "components" => ["CatalogueLayout" => CatalogueLayout::class],
];
