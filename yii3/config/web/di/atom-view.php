<?php

declare(strict_types=1);

use App\Components\CatalogueLayout;
use Atom\View\Render\ViewRenderer;
use Atom\Yii3\AtomView;

return [
    AtomView::class => [
        '__construct()' => ['directory' => \CatalogueData\Catalogue::TEMPLATES],
    ],
    ViewRenderer::class => static fn (): ViewRenderer => AtomView::renderer([
        "CatalogueLayout" => CatalogueLayout::class,
    ], componentDirectory: \CatalogueData\Catalogue::COMPONENTS, strictComponents: true),
];
