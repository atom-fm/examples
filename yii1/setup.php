<?php

declare(strict_types=1);

if (!is_file(__DIR__ . "/.cookie-key")) {
    file_put_contents(__DIR__ . "/.cookie-key", bin2hex(random_bytes(32)));
}
