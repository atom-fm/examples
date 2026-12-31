<?php

declare(strict_types=1);

namespace App\Components;

use Atom\Page\Page;
use Atom\View\Component\Fragment;
use Atom\View\Component\TemplateComponent;
use Atom\View\Component\TemplateFragment;

final class CatalogueLayout extends TemplateComponent
{
    public ?Page $page = null;
    public string $title = "";
    public Fragment|TemplateFragment|null $content = null;
}
