<?php

declare(strict_types=1);

namespace Catalogue\Tests\Pages;

use Atom\Page\State;
use Atom\Page\PageRoute;
use Atom\Page\FromQuery;
use Atom\Yii1\Page;
use BrowserTests\Draft;

require_once __DIR__ . "/Draft.php";

#[PageRoute("/browser-state", name: "browser_state", title: "State")]
final class StatePage extends Page
{
    public bool $usesAssetBundle = true;
    public string $tokenField = "_csrf";

    public string $title;

    #[FromQuery]
    public int $workspace = 1;

    #[State]
    public readonly Draft $draft;

    public function template(): string
    {
        return __DIR__ . "/StatePage.atom.html";
    }

    public function init(): void
    {
        $this->draft ??= new Draft();
        $this->title = "Initial count " . $this->draft->item->count . " in workspace " . $this->workspace;
    }
}
