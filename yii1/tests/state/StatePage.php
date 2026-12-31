<?php

declare(strict_types=1);

namespace Catalogue\Tests\Pages;

use Atom\Page\State;
use Atom\Page\PageRoute;
use Atom\Page\FromQuery;
use Atom\Yii1\RoutedPage;
use BrowserTests\Draft;

require_once __DIR__ . "/Draft.php";

#[PageRoute("/browser-state", name: "browser_state")]
final class StatePage extends RoutedPage
{
    public bool $usesAssetBundle = true;
    public string $tokenField = "_csrf";

    #[FromQuery]
    public int $workspace = 1;

    public string $initialTitle;

    #[State]
    public readonly Draft $draft;

    public function template(): string
    {
        return __DIR__ . "/StatePage.atom.html";
    }

    public function init(): void
    {
        $this->draft ??= new Draft();
        \Yii::app()->controller->pageTitle = $this->initialTitle = "Initial count " . $this->draft->item->count . " in workspace " . $this->workspace;
    }
}
