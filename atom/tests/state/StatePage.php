<?php

declare(strict_types=1);

namespace BrowserTests;

use App\Components\CatalogueLayout;
use Atom\Page\Page;
use Atom\Page\PageRoute;
use Atom\Page\State;
use Atom\Session\SessionInterface;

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

    // Atom posts the serialized state. Mirror it in the session for fresh GETs and tabs.
    public function get(SessionInterface $session): void
    {
        [$count, $label, $active] = $session->get("test.item", [0, "empty", false]);
        $item = $this->draft->item;
        $item->count = $count;
        $item->label = $label;
        $item->active = $active;
    }
}
