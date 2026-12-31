<?php

declare(strict_types=1);

namespace App\Pages;

use Atom\Page\State;
use RuntimeException;

trait ViewState
{
    #[State]
    public array $draft = ["selection" => [9, 12, 21], "stage" => "editing", "revision" => 0];

    private function checkDraft(): void
    {
        $size = (int) getenv("ATOM_BENCH_STATE_BYTES");
        $expected = $_SERVER["REQUEST_METHOD"] === "GET" ? 1 : ($_POST["price"] === "bad" ? 2 : 3);
        $this->draft["revision"]++;
        if ($expected === 1) {
            $this->draft["payload"] = "";
            $this->draft["payload"] = str_repeat("x", $size - $this->draftBytes());
        }
        if ($this->draft["revision"] !== $expected || $this->draftBytes() !== $size) {
            throw new RuntimeException("Unexpected view state revision or payload size.");
        }
    }

    private function draftBytes(): int
    {
        return strlen(json_encode(["draft" => $this->draft], JSON_THROW_ON_ERROR));
    }
}
