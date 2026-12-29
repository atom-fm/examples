<?php

declare(strict_types=1);

if (!is_file(__DIR__ . "/.env")) {
    $config = file_get_contents(__DIR__ . "/.env.example");
    file_put_contents(__DIR__ . "/.env", str_replace("APP_KEY=", "APP_KEY=base64:" . base64_encode(random_bytes(32)), $config));
}
