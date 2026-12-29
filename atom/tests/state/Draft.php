<?php

declare(strict_types=1);

namespace BrowserTests;

use Atom\Di\Attributes\Inject;
use Atom\Page\PageAction;
use Atom\Session\SessionInterface;

final class Draft
{
    public function __construct(public readonly Item $item = new Item()) {}
}

final class Item
{
    public int $count = 0;
    public string $label = "empty";
    public bool $active = false;

    #[PageAction]
    public function add(int $amount, string $label, bool $active, #[Inject(SessionInterface::class)] SessionInterface $session): void
    {
        $this->count += $amount;
        $this->label = $label;
        $this->active = $active;
        $session->put("test.item", [$this->count, $label, $active]);
    }

    public function summary(): string
    {
        return $this->label . "-" . $this->count . "-" . ($this->active ? "on" : "off");
    }
}
