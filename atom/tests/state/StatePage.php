<?php

declare(strict_types=1);

namespace BrowserTests;

use App\Components\CatalogueLayout;
use Atom\Page\Page;
use Atom\Page\PageRoute;
use Atom\Page\State;

#[PageRoute("/browser-state")]
final class StatePage extends Page
{
    public ?string $layout = CatalogueLayout::class;
    public string $title = "State test";

    #[State]
    public readonly Draft $draft;

    public function __construct()
    {
        $this->draft = new Draft();
    }
}
