<?php

declare(strict_types=1);

namespace App\Tests\Pages;

use Atom\Page\State;
use Atom\Page\PageRoute;
use Atom\Page\FromQuery;
use Atom\Symfony\Page;
use BrowserTests\Draft;

require_once dirname(__DIR__) . "/state/Draft.php";

#[PageRoute("/browser-state", name: "browser_state", title: "State")]
final class StatePage extends Page
{
    public bool $usesAssetBundle = false;
    public string $tokenField = "_csrf";

    #[FromQuery]
    public int $workspace = 1;

    public string $title;

    #[State]
    public readonly Draft $draft;

    public function template(): string
    {
        return dirname(__DIR__) . "/state/StatePage.atom.html";
    }

    public function init(): void
    {
        $this->draft ??= new Draft();
        $this->title = "Initial count " . $this->draft->item->count . " in workspace " . $this->workspace;
    }
}
